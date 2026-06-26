<?php

namespace RAP4;

use Ampersand\AmpersandApp;
use Exception;
use Ampersand\Core\Atom;
use Ampersand\Core\Concept;
use Ampersand\Rule\ExecEngine;
use Ampersand\Core\Link;
use Ampersand\Extension\RAP4\Command;

/* Ampersand commands must not be changed in this file, but in a configuration yaml file.
 *
 * User scripts and generated content are stored in
 * /var/www/data/scripts/<userId>/<scriptId>/<versionId>/script.adl
 * /var/www/data/scripts/<userId>/<scriptId>/<versionId>/diagnosis
 * /var/www/data/scripts/<userId>/<scriptId>/<versionId>/atlas
 * /var/www/data/scripts/<userId>/<scriptId>/<versionId>/fSpec
 * /var/www/data/scripts/<userId>/<scriptId>/prototype # only the last generated proto is kept
 */

/**
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 * Phan analyzes the inner body of this closure as if it were a closure declared in ExecEngine.
 */
ExecEngine::registerFunction('PerformanceTest', function ($scriptAtomId, $userId) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this
    $total = 5;
    for ($i = 0; $i < $total; $i++) {
        $this->debug("Compiling {$i}/{$total}: start");
        set_time_limit(600);

        $scriptVersionInfo = ExecEngine::getFunction('CompileToNewVersion')->call($this, $scriptAtomId, $userId);
        if ($scriptVersionInfo === false) {
            throw new Exception("Error while compiling new script version", 500);
        }

        ExecEngine::getFunction('CompileWithAmpersand')->call($this, 'makeAtlas', $scriptVersionInfo['id'], $scriptVersionInfo['relpath'], $userId);

        $this->debug("Compiling {$i}/{$total}: end");
    }
});

/**
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 * Phan analyzes the inner body of this closure as if it were a closure declared in ExecEngine.
 */
ExecEngine::registerFunction('CompileToNewVersion', function ($scriptAtomId, $userId) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this
    $model = $ee->getApp()->getModel();

    $this->info("CompileToNewVersion({$scriptAtomId},$userId)");

    $scriptAtom = $model->getConceptByLabel('Script')->makeAtom($scriptAtomId);
    $scriptVersionAtom = $model->getConceptByLabel('ScriptVersion')->createNewAtom();

    // The relative path of the source file must be something like:
    // ./scripts/<userId>/<scriptId>/<versionId>/script.adl
    $basePath = "scripts/{$userId}/{$scriptAtom->getId()}/{$scriptVersionAtom->getId()}";
    $srcRelPath = "{$basePath}/script.adl";
    // v2 framework: the data directory is /var/www/data (global.dataPath), a sibling of
    // global.absolutePath (=/var/www/backend). Use the framework's own data-dir API instead
    // of the v1 assumption absolutePath.'/data'. getDataDirectory() ends with a separator.
    $srcAbsPath = $ee->getApp()->getSettings()->getDataDirectory() . $srcRelPath;

    // Script content ophalen en schrijven naar bestandje
    $links = $scriptAtom->getLinks('content[Script*ScriptContent]');
    if (empty($links)) {
        // No content to compile: report it and return instead of throwing. The
        // rule's violation still runs its DelPair;compileRequest reset afterwards,
        // so a contentless script stops re-firing this function — one bad script
        // can no longer 500 and poison every later transaction.
        $scriptAtom->link('Please enter a script before compiling.', 'compileresponse[Script*CompileResponse]')->add();
        return;
    }
    // Make sure that script(version) folder exists
    if (!file_exists(dirname($srcAbsPath))) {
        mkdir(dirname($srcAbsPath), 0777, true);
    }
    // Write script content to script.adl and ScriptVersion
    file_put_contents($srcAbsPath, $scriptContent = current($links)->tgt()->getId());
    $scriptVersionAtom->link($scriptContent, 'content[ScriptVersion*ScriptContent]')->add();

    // Compile the file. Only to check for errors.
    $command = new Command(
        'ampersand check --build-recipe Prototype script.adl',
        [],
        $ee->getLogger()
    );
    $command->execute(dirname($srcAbsPath));

    // Save compile output
    $scriptAtom->link($command->getResponse(), 'compileresponse[Script*CompileResponse]')->add();

    // Script ok (exitcode 0)
    if ($command->getExitcode() == 0) {
        // Create new script version atom and add to rel version[Script*ScriptVersion]
        $scriptVersionAtom->link($scriptVersionAtom, 'scriptOk[ScriptVersion*ScriptVersion]')->add();
        $scriptAtom->link($scriptVersionAtom, 'version[Script*ScriptVersion]')->add();

        // Create a trigger for repopulating the Atlas
        setProp('loadedInRAP4Ok[ScriptVersion*ScriptVersion]', $scriptVersionAtom, false);

        // Create representation of file object and link to script version
        $sourceFO = createFileObject($ee->getApp(), $srcRelPath, basename($srcRelPath));
        $scriptVersionAtom->link($sourceFO, 'source[ScriptVersion*FileObject]')->add();

        // create basePath, indicating the relative path to the context stuff of this scriptversion. (Needed by the atlas for its graphics)
        $scriptVersionAtom->link($basePath, 'basePath[ScriptVersion*FilePath]')->add();

        // Generate graphics for both the documentation and the atlas.
        $command = new Command(
            'ampersand documentation',
            [
                "--no-text"             // omit the document, so generate graphics only.
                ,
                "--format docx"         // needed, or else Ampersand will not run.
                ,
                basename($srcAbsPath)   // this is 'script.adl'
            ],
            $ee->getLogger()
        );
        $command->execute(dirname($srcAbsPath));

        return ['id' => $scriptVersionAtom->getId(), 'relpath' => $srcRelPath];
    } else { // Script not ok (exitcode != 0)
        return false;
    }
});

/**
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 * Phan analyzes the inner body of this closure as if it were a closure declared in ExecEngine.
 */
ExecEngine::registerFunction('CompileWithAmpersand', function (string $action, string $scriptId, string $scriptVersionId, string $srcRelPath, string $userName) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this
    $model = $ee->getApp()->getModel();

    $scriptAtom = $model->getConceptByLabel('Script')->makeAtom($scriptId);
    $scriptVersionAtom = $model->getConceptByLabel('ScriptVersion')->makeAtom($scriptVersionId);

    // Script bestand voeren aan Ampersand compiler
    switch ($action) {
        case 'diagnosis':
            ExecEngine::getFunction('Diagnosis')->call($this, $srcRelPath, $scriptVersionAtom);
            break;
        case 'makeAtlas':
            ExecEngine::getFunction('makeAtlas')->call($this, $srcRelPath, $scriptVersionAtom);
            break;
        case 'fspec':
            ExecEngine::getFunction('CAnalysis')->call($this, $srcRelPath, $scriptVersionAtom);
            break;
        case 'prototype':
            ExecEngine::getFunction('Prototype')->call($this, $srcRelPath, $scriptAtom, $scriptVersionAtom, $userName);
            break;
        default:
            $this->error("The ExecEngine function 'CompileWithAmpersand' does not know the action '{$action}'");
            break;
    }
});

/**
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 * Phan analyzes the inner body of this closure as if it were a closure declared in ExecEngine.
 */
ExecEngine::registerFunction('CAnalysis', function (string $path, Atom $scriptVersionAtom) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this

    $filename  = pathinfo($path, PATHINFO_FILENAME);
    $relDir    = pathinfo($path, PATHINFO_DIRNAME);
    $workDir   = $ee->getApp()->getSettings()->getDataDirectory() . $relDir;

    // Compile the file, only to check for errors.
    $command = new Command(
        'ampersand documentation',
        ['script.adl', '--format docx', '--no-graphics', '--language=NL', '--ConceptualAnalysis', "--verbosity debug"],
        $ee->getLogger()
    );
    $command->execute($workDir);

    // Populate 'funcSpecOk' upon success
    setProp('funcSpecOk[ScriptVersion*ScriptVersion]', $scriptVersionAtom, $command->getExitcode() == 0);
    // Do not display the compiler response when generating the text file. Instead, send it to the log.E
    // $scriptVersionAtom->link($command->getResponse(), 'compileresponse[ScriptVersion*CompileResponse]')->add();

    // Create fSpec and link to scriptVersionAtom
    $foObject = createFileObject(
        $ee->getApp(),
        "{$relDir}/{$filename}.docx",
        "Conceptual Analysis"
    );
    $scriptVersionAtom->link($foObject, 'funcSpec[ScriptVersion*FileObject]')->add();
});

/**
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 * Phan analyzes the inner body of this closure as if it were a closure declared in ExecEngine.
 */
ExecEngine::registerFunction('Diagnosis', function (string $path, Atom $scriptVersionAtom) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this

    $filename  = pathinfo($path, PATHINFO_FILENAME);
    $relDir    = pathinfo($path, PATHINFO_DIRNAME);
    $workDir   = $ee->getApp()->getSettings()->getDataDirectory() . $relDir;

    // Create fspec with diagnosis chapter
    $command = new Command(
        'ampersand documentation',
        ['script.adl', '--format docx', '--no-graphics', '--language NL', '--Diagnosis', '--output-dir ./diagnosis', "--verbosity warn"],
        $ee->getLogger()
    );
    mkdir("diagnosis", 0755, true);
    $command->execute($workDir);

    // Populate 'diagOk' upon success
    setProp('diagOk[ScriptVersion*ScriptVersion]', $scriptVersionAtom, $command->getExitcode() == 0);
    $scriptVersionAtom->link($command->getResponse(), 'compileresponse[ScriptVersion*CompileResponse]')->add();

    // Create diagnose and link to scriptVersionAtom
    $foObject = createFileObject(
        $ee->getApp(),
        "{$relDir}/diagnosis/{$filename}.docx",
        "Diagnosis"
    );
    $scriptVersionAtom->link($foObject, 'diag[ScriptVersion*FileObject]')->add();
});

/**
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 * Phan analyzes the inner body of this closure as if it were a closure declared in ExecEngine.
 */
ExecEngine::registerFunction('makeAtlas', function (string $path, Atom $scriptVersionAtom) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this
    $model = $ee->getApp()->getModel();

    $filename  = pathinfo($path, PATHINFO_FILENAME);
    $relDir    = pathinfo($path, PATHINFO_DIRNAME);
    $workDir   = $ee->getApp()->getSettings()->getDataDirectory() . $relDir;

    // Compile the file, only to check for errors.
    $command = new Command(
        'ampersand population',
        ['script.adl', '--output-dir="./"', '--build-recipe Grind', '--output-format json', '--verbosity warn'],
        $ee->getLogger()
    );
    $command->execute($workDir);
    // upon success, the generated file is: ./atlas/<scriptname without extension>_generated_pop.json

    if ($command->getExitcode() == 0) {
        // Open and decode generated metaPopulation.json file
        $pop = file_get_contents("{$workDir}/script_generated_pop.json");
        if ($pop === false) {
            throw new Exception("Generated Atlas population file not found for script'");
        }
        $pop = json_decode($pop, true);

        // --- Atlas-load brug (namespace-alignment bewust uitgesteld) -------------
        // De meatgrinder (build-recipe Grind) schrijft de FormalAmpersand-metamodelnamen
        // genamespaced als "FormalAmpersand.X" (Ampersand >= v5.1.2). RAP houdt dat metamodel
        // sinds RAP4 onder de KALE namen (PATTERN "Static relations from FormalAmpersand").
        // Tot RAP's model naar de FormalAmpersand-namespace is gemigreerd, overbruggen we hier
        // door dat ene prefix te strippen. De atom-id's zelf zijn al kaal (bv. "Try", "A").
        // RAP modelleert bewust een SUBSET van FormalAmpersand; concepten/relaties buiten die
        // subset (bv. ctxds, term-combinatoren, lege meta-concepten) worden opzettelijk niet
        // geladen -- we slaan ze over en loggen dat, i.p.v. de hele Atlas te laten falen.
        $stripFA = fn (string $name): string => str_replace('FormalAmpersand.', '', $name);

        // Add atoms to database
        foreach ($pop['atoms'] as $atomPop) {
            if (empty($atomPop['atoms'])) {
                continue; // leeg meta-concept: niets te laden
            }
            $conceptId = $stripFA($atomPop['concept']);
            try {
                $concept = $model->getConcept($conceptId);
            } catch (Exception $e) {
                $ee->getLogger()->notice("makeAtlas: concept '{$conceptId}' overgeslagen (buiten RAP's metamodel-subset)");
                continue;
            }
            $atom = null;
            foreach ($atomPop['atoms'] as $atomId) {
                $atom = getRAPAtom($atomId, $concept);
                $atom->add(); // Add to database
            }
            // Link Context atom to the ScriptVersion
            if ($concept->getId() == 'Context' && $atom !== null) {
                $scriptVersionAtom->link($atom, 'context[ScriptVersion*Context]')->add();
            }
        }

        // Add links to database
        foreach ($pop['links'] as $linkPop) {
            if (empty($linkPop['links'])) {
                continue; // lege meta-relatie: niets te laden
            }
            $relationSig = $stripFA($linkPop['relation']);
            try {
                $relation = $model->getRelation($relationSig);
            } catch (Exception $e) {
                $ee->getLogger()->notice("makeAtlas: relatie '{$relationSig}' overgeslagen (buiten RAP's metamodel-subset)");
                continue;
            }
            foreach ($linkPop['links'] as $pair) {
                $link = new Link(
                    $relation,
                    getRAPAtom($pair['src'], $relation->srcConcept),
                    getRAPAtom($pair['tgt'], $relation->tgtConcept)
                );
                $link->add();
            }
        }
    }

    // Populate 'loadedInRAP4Ok' to signal success to the ExecEngine
    setProp('loadedInRAP4Ok[ScriptVersion*ScriptVersion]', $scriptVersionAtom, $command->getExitcode() == 0);
    $scriptVersionAtom->link($command->getResponse(), 'compileresponse[ScriptVersion*CompileResponse]')->add();
});

/**
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 * Phan analyzes the inner body of this closure as if it were a closure declared in ExecEngine.
 */
ExecEngine::registerFunction('Prototype', function (string $path, Atom $scriptAtom, Atom $scriptVersionAtom, string $userName) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this

    $scriptContentPairs = $scriptVersionAtom->getLinks('content[ScriptVersion*ScriptContent]');

    $serverName = getenv('RAP_HOST_NAME');
    $userProtoImage = getenv('RAP_STUDENT_PROTO_IMAGE');
    $userProtoLogConfig = getenv('RAP_STUDENT_PROTO_LOG_CONFIG');
    if ($userProtoLogConfig === false) {
        $userProtoLogConfig = 'logging.yaml';
    }

    if (count($scriptContentPairs) != 1) {
        throw new Exception("No (or multiple) script content found for '{$scriptVersionAtom}'", 500);
    }

    $scriptContent = $scriptContentPairs[0]->tgt()->getId();
    $scriptContentForCommandline = base64_encode($scriptContent);

    //paths
    $relDir       = pathinfo($path, PATHINFO_DIRNAME);
    $workDir      = $ee->getApp()->getSettings()->getDataDirectory() . $relDir;

    //zip
    $projectFolder = "{$workDir}/project";
    $mainAdl = "{$projectFolder}/main.adl";

    mkdir($projectFolder);
    file_put_contents($mainAdl, $scriptContent);

    $zipFile = "{$workDir}/project.zip";
    $zip = new \ZipArchive;
    $zip->open($zipFile, \ZipArchive::CREATE);
    $files = new \RecursiveIteratorIterator(
        new \RecursiveDirectoryIterator($projectFolder),
        \RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($projectFolder) + 1);

            $zip->addFile($filePath, $relativePath);
        }
    }

    $zip->close();

    $zipContent = file_get_contents($zipFile);
    $zipContentForCommandline = base64_encode($zipContent);
    $mainAldForCommandLine = base64_encode("main.adl");

    $userName = sanitize_username($userName);

    $deployment = getenv('RAP_DEPLOYMENT');
    if ($deployment == 'Kubernetes') {
        /** Deployed on Kubernetes Cluster
         * Save user-manifest-template.yaml at a logical location
         * - Copy user-manifest-template.yaml as user-manifest-{{user}}.yaml to /data/
         * - replace {{user}} and {{namespace}}
         * - replace {{adl-base64}} with base64 compiled adl file
         * - save
         * - run kubectl apply -f "user-manifest-{{user}}.yaml"
         */

        $namespace = getenv('RAP_KUBERNETES_NAMESPACE');
        $suffix = substr($namespace, 3);

        $getImageCommand = new Command(
            "kubectl get deployment/user-prototype{$suffix} -n {$namespace}",
            [
                "-o=jsonpath='{\$.spec.template.spec.containers[0].image}'"
            ],
            $ee->getLogger()
        );

        $getImageCommand->execute();

        $containerImage = $getImageCommand->getResponse();

        $hostname = getenv('RAP_HOST_NAME');
        $hostname = "{$userName}.{$hostname}";


        $dbName = "rap-db{$suffix}";

        $dbSecret = "db-secrets{$suffix}";

        $tlsSecret = "{$userName}-tls{$suffix}";

        // Location to save files
        $manifestFile = $ee->getApp()->getSettings()->get('global.absolutePath') . '/bootstrap/files/user-manifest-template.yaml';

        // Open user-manifest-template.yaml
        $manifest = file_get_contents($manifestFile);
        if ($manifest === false) {
            throw new Exception("Student manifest template not found for '{$scriptVersionAtom}', workDir: {$workDir}, manifestFile: {$manifestFile}", 500);
        }
        // replace {{user}}, {{namespace}} and {{scriptContent}}
        $manifest = str_replace("{{user}}", $userName, $manifest);
        $manifest = str_replace("{{namespace}}", $namespace, $manifest);
        $manifest = str_replace("{{containerImage}}", $containerImage, $manifest);
        $manifest = str_replace("{{dbName}}", $dbName, $manifest);
        $manifest = str_replace("{{dbSecrets}}", $dbSecret, $manifest);
        $manifest = str_replace("{{hostName}}", $hostname, $manifest);
        $manifest = str_replace("{{tlsSecret}}", $tlsSecret, $manifest);
        $manifest = str_replace("{{zipContent}}", $zipContentForCommandline, $manifest);
        $manifest = str_replace("{{mainAdl}}", $mainAldForCommandLine, $manifest);

        // Save manifest file
        $userManifestFile = "{$workDir}/user-manifest-{$userName}.yaml";
        file_put_contents($userManifestFile, $manifest);

        // Call Kubernetes API to add script
        $command = new Command(
            "kubectl apply",
            [
                "-f",
                "\"{$userManifestFile}\""
            ],
            $ee->getLogger()
        );
        $command->execute();
    } else {
        /** Deployed with Docker Compose */

        // Stop any existing prototype container for this user
        $remove = new Command(
            "docker rm",
            [
                "-f",
                "\"{$userName}\""
            ],
            $ee->getLogger()
        );
        $remove->execute();

        // Run user prototype with Docker
        $command = new Command(
            "echo \"{$zipContentForCommandline} {$mainAldForCommandLine}\" | docker run",
            [
                "--name \"{$userName}\"",
                "--rm",   # deletes the container when it is stopped. Useful to prevent container disk space usage to explode.
                "-i",
                "-p 8000:80",
                "-a stdin",  // stdin ensures that the content of the script is available in the container.
                "--network proxy", // the reverse proxy Traefik is in the proxy network
                "--label traefik.enable=true", // label for Traefik to route trafic
                "--label traefik.docker.network=proxy",  // solving RAP issue #92
                "--label traefik.http.routers.{$userName}-insecure.rule=\"Host(\\`{$userName}.{$serverName}\\`)\"", // e.g. user123.rap.cs.ou.nl
                "--label user-prototype", // label used by cleanup process to remove all (expired) user prototypes
                "-e AMPERSAND_DBHOST=" . getenv('AMPERSAND_DBHOST'), // use same database host as the RAP4 application itself
                "-e AMPERSAND_DBNAME=\"user_{$userName}\"",
                "-e AMPERSAND_DBUSER=" . getenv('AMPERSAND_DBUSER'), // TODO change db user to a user prototype specific user with less privileges and limited to databases with prefix 'user_'
                "-e AMPERSAND_DBPASS=" . getenv('AMPERSAND_DBPASS'),
                "-e AMPERSAND_PRODUCTION_MODE=\"false\"", // user must be able to reset his/her application
                "-e AMPERSAND_DEBUG_MODE=\"true\"", // show user detailed log information, is needed otherwise user is e.g. not redirected to reinstall page
                "-e AMPERSAND_SERVER_URL=\"https://{$userName}.{$serverName}\"",
                "-e AMPERSAND_LOG_CONFIG={$userProtoLogConfig}", // use high level logging
                $userProtoImage // image name to run
            ],
            $ee->getLogger()
        );
        $command->execute();

        // Add docker container also to rap_db network
        $command2 = new Command(
            "docker network connect rap_db {$userName}",
            [],
            $ee->getLogger()
        );
        $command2->execute();
    }

    sleep(5); //  helps to reduce "bad gateway" and "404 page not found" errors.

    // Populate 'protoOk' upon success
    setProp('protoOk[ScriptVersion*ScriptVersion]', $scriptVersionAtom, $command->getExitcode() == 0);

    $message = $command->getExitcode() === 0 ? "<a href=\"http://{$userName}.{$serverName}\" target=\"_blank\">Open prototype</a>" : $command->getResponse();
    $scriptVersionAtom->link($message, 'compileresponse[ScriptVersion*CompileResponse]')->add();
});

/**Sanitize the username
 * As the user is allowed to choose any name, it is possible that the name they chose does not conform to restrictions places on the string in certain use cases.
 * For example, a user could use special characters in their username. This might violate the restrictions placed on strings in a kubernetes metadata.name field.
 * Therefore we remove all characters deemed unfit, and create a hash from these characters and append this hash at the end.
 * To prevent casting errors between int and string, we append 'st' at the beginning.
 */
function sanitize_username($username)
{
    // Define the pattern of illegal characters
    $pattern = '/[^a-zA-Z0-9]/';

    // Find all illegal characters
    preg_match_all($pattern, $username, $matches);

    // Remove illegal characters
    $sanitized_username = preg_replace($pattern, '', $username);

    // Create a hash of the illegal characters
    $hash = !empty($matches[0]) ? substr(md5(implode($matches[0])), 0, 5) : '';

    // Append the hash to the sanitized username
    $sanitized_username .= $hash;

    $sanitized_username = 'st' . $sanitized_username;

    return strtolower($sanitized_username);
}

/**
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 * Phan analyzes the inner body of this closure as if it were a closure declared in ExecEngine.
 */
ExecEngine::registerFunction('Cleanup', function ($atomId, $cptId) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this

    $atom = $ee->getApp()->getModel()->getConcept($cptId)->makeAtom($atomId);
    deleteAtomAndLinks($atom, $ee);
});

function deleteAtomAndLinks(Atom $atom, ExecEngine $ee)
{
    static $skipRelations = ['context[ScriptVersion*Context]'];

    $model = $ee->getApp()->getModel();

    $ee->debug("Cleanup called for '{$atom}'");

    // Don't cleanup atoms with REPRESENT type
    if (!$atom->concept->isObject()) {
        $ee->debug("Skip cleanup: concept '{$atom->concept}' is not an object");
        return;
    };

    // Skip cleanup if atom does not exists (anymore)
    if (!$atom->exists()) {
        $ee->debug("Skip cleanup: atom '{$atom}' does not exist (anymore)");
        return;
    };

    // List for additional atoms that must be removed
    $cleanup = [];

    // Walk all relations
    foreach ($model->getRelations() as $rel) {
        if (in_array($rel->signature, $skipRelations)) {
            continue; // Skip relations that are explicitly excluded
        }

        // If cleanup-concept is in same typology as relation src concept
        if ($atom->concept->inSameClassificationTree($rel->srcConcept)) {
            foreach ($atom->getLinks($rel) as $link) {
                // Tgt atom in cleanup set
                $ee->debug("Also cleanup atom: {$link->tgt()}");
                $cleanup[] = $link->tgt();
            }
            $rel->deleteAllLinks($atom, 'src');
        }
        // If cleanup-concept is in same typology as relation tgt concept
        if ($atom->concept->inSameClassificationTree($rel->tgtConcept)) {
            foreach ($atom->getLinks($rel, true) as $link) {
                // Tgt atom in cleanup set
                $ee->debug("Also cleanup atom: {$link->src()}");
                $cleanup[] = $link->src();
            }
            $rel->deleteAllLinks($atom, 'tgt');
        }
    }

    // Delete atom
    $atom->delete();

    // Remove duplicates
    $cleanup = array_map('array_unique', $cleanup);

    // Delete atom and links recursively
    foreach ($cleanup as $item) {
        call_user_func('deleteAtomAndLinks', $item, $ee);
    }
}

/**
 * Undocumented function
 *
 * @param string $atomId
 * @param \Ampersand\Core\Concept $concept
 * @return \Ampersand\Core\Atom
 */
function getRAPAtom(string $atomId, Concept $concept): Atom
{
    static $rapAtoms = []; // instantiate only the first time the function is called

    // Non-scalar atoms get a new unique identifier
    if ($concept->isObject()) {
        // Caching of atom identifier is done by its largest concept
        $largestC = $concept->getLargestConcept()->getId();

        // If atom is already changed earlier, use new id from cache
        if (isset($rapAtoms[$largestC]) && array_key_exists($atomId, $rapAtoms[$largestC])) {
            return $concept->makeAtom($rapAtoms[$largestC][$atomId]); // Atom itself is instantiated with $concept (!not $largestC)

            // Else create new id and store in cache
        } else {
            $atom = $concept->createNewAtom(); // Create new atom (with generated id)
            $rapAtoms[$largestC][$atomId] = $atom->getId(); // Cache pair of old and new atom identifier
            return $atom;
        }
    } else {
        return $concept->makeAtom($atomId);
    }
}

/**
 * Undocumented function
 *
 * @param string $propertyRelationSignature name of ampersand property relation that must be (de)populated
 * @param \Ampersand\Core\Atom $atom
 * @param bool $bool specifies if property must be populated (true) or depopulated (false)
 * @return void
 */
function setProp(string $propertyRelationSignature, Atom $atom, bool $bool)
{
    // Before deleteLink always addLink (otherwise Exception will be thrown when link does not exist)
    $atom->link($atom, $propertyRelationSignature)->add();
    if (!$bool) {
        $atom->link($atom, $propertyRelationSignature)->delete();
    }
}

// Activate the single default role of a session's account on the FRAMEWORK relation
// PrototypeContext.sessionActiveRoles. This runs in the framework layer (PHP), on
// purpose: the built-in {EX} InsPair cannot write PrototypeContext.sessionActiveRoles,
// but the Link API can (it is the same path the role switcher uses). The SIAM login
// rule calls this so a freshly logged-in session gets exactly its accDefaultRole as
// the active role -- never the leftover anonymous role (which would read as logout).
ExecEngine::registerFunction('ActivateDefaultRole', function ($sessionId) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this;
    $model = $ee->getApp()->getModel();
    $activeRolesRel = 'PrototypeContext.sessionActiveRoles[SESSION*PrototypeContext.Role]';

    $session = $model->getConceptByLabel('SESSION')->makeAtom($sessionId);

    // session -> account -> single default role
    $accLinks = $session->getLinks('sessionAccount[SESSION*Account]');
    if (empty($accLinks)) {
        return; // no account: nothing to activate (anonymous sessions are seeded elsewhere)
    }
    $defLinks = current($accLinks)->tgt()->getLinks('accDefaultRole[Account*Role]');
    if (empty($defLinks)) {
        return;
    }
    $defaultRoleId = current($defLinks)->tgt()->getId();
    // The framework Role concept (PrototypeContext.Role) -- obtained the way the
    // role switcher does; getConceptByLabel does not accept the qualified name.
    $pcRole = $model->getRoleConcept()->makeAtom($defaultRoleId);

    // Replace whatever is active with exactly the default role.
    foreach ($session->getLinks($activeRolesRel) as $link) {
        $link->delete();
    }
    $session->link($pcRole, $activeRolesRel)->add();
});

/**
 * Undocumented function
 *
 * @param \Ampersand\AmpersandApp $app
 * @param string $relPath
 * @param string $displayName
 * @return \Ampersand\Core\Atom
 */
function createFileObject(AmpersandApp $app, string $relPath, string $displayName): Atom
{
    $foAtom = $app->getModel()->getConceptByLabel('FileObject')->createNewAtom();
    $foAtom->link($relPath, 'filePath[FileObject*FilePath]')->add();
    $foAtom->link($displayName, 'originalFileName[FileObject*FileName]')->add();

    return $foAtom;
}

/**
 * Real-time term type-checking via the Ampersand daemon (workstream B, cap 3).
 *
 * Sends the script (context) plus a single term to the `ampersand serve` daemon
 * and stores the daemon's verdict (JSON: {ok, diagnostics, term}) so the UI can
 * show errors or the accepted term. RAP never embeds the compiler for this — it
 * calls the daemon over the internal rap_compute network (architecture §3B, D7).
 * Proven working: RAP container -> daemon container /translate.
 *
 * The daemon URL comes from RAP_DAEMON_URL (docker-compose), default the internal
 * service name. To activate from the model, add (Scripts.adl):
 *   RELATION daemonTermReq[ScriptVersion*ADLTerm] [UNI]
 *   RELATION daemonTermResult[ScriptVersion*CheckResult] [UNI]
 *   REPRESENT ADLTerm TYPE ALPHANUMERIC   REPRESENT CheckResult TYPE BIGALPHANUMERIC
 *   ROLE ExecEngine MAINTAINS "Check term with daemon"
 *   RULE "Check term with daemon": daemonTermReq |- daemonTermResult;V
 *   VIOLATION (TXT "{EX} DaemonCheckTerm;", SRC scriptPath, TXT ";", SRC I, TXT ";", SRC daemonTermReq)
 *
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 */
ExecEngine::registerFunction('DaemonCheckTerm', function (string $path, Atom $scriptVersionAtom, string $term) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this

    $relDir  = pathinfo($path, PATHINFO_DIRNAME);
    $workDir = $ee->getApp()->getSettings()->getDataDirectory() . $relDir;
    $scriptText = @file_get_contents("{$workDir}/script.adl") ?: '';

    $daemonUrl = getenv('RAP_DAEMON_URL') ?: 'http://ampersand-daemon:8080';
    $payload = json_encode(['script' => $scriptText, 'term' => $term]);

    $ch = curl_init("{$daemonUrl}/translate");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 15,
    ]);
    $resp = curl_exec($ch);
    if ($resp === false) {
        $err = curl_error($ch);
        $ee->getLogger()->error("DaemonCheckTerm: daemon unreachable at {$daemonUrl}: {$err}");
        $resp = json_encode(['ok' => false, 'diagnostics' => [['severity' => 'error', 'message' => ["Type-check daemon unreachable: {$err}"]]]]);
    }
    curl_close($ch);

    // Store the daemon's verdict for the UI (see model snippet in the docblock above).
    $scriptVersionAtom->link($resp, 'daemonTermResult[ScriptVersion*CheckResult]')->add();
});

/**
 * Atlas round-trip (workstream A): turn an edited Atlas population back into an
 * .adl script via the daemon's /import endpoint.
 *
 * When a user edits the structure in the Atlas, RAP exports that script's
 * population as JSON (Simon van Roozendaal's `Atlas population` interface — the
 * remaining piece to port to the current metamodel) and passes it here. The
 * daemon reconstructs an .adl script (AtlasImport -> P_Context -> showP) which we
 * store as the script's content, so editing-without-writing-ADL becomes a script.
 *
 * Same plumbing as DaemonCheckTerm (RAP_DAEMON_URL, internal rap_compute network).
 * The compiler half is proven: a population dump round-trips to a valid .adl.
 *
 * @phan-closure-scope \Ampersand\Rule\ExecEngine
 */
ExecEngine::registerFunction('DaemonAtlasImport', function (Atom $scriptVersionAtom, string $populationJson) {
    /** @var \Ampersand\Rule\ExecEngine $ee */
    $ee = $this; // because autocomplete does not work on $this

    $daemonUrl = getenv('RAP_DAEMON_URL') ?: 'http://ampersand-daemon:8080';
    $ch = curl_init("{$daemonUrl}/import");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode(['dump' => $populationJson]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 30,
    ]);
    $resp = curl_exec($ch);
    if ($resp === false) {
        $ee->getLogger()->error("DaemonAtlasImport: daemon unreachable at {$daemonUrl}: " . curl_error($ch));
        curl_close($ch);
        return;
    }
    curl_close($ch);

    $result = json_decode($resp, true);
    if (!empty($result['ok']) && isset($result['adl'])) {
        // Reconstructed script: store it as the new script content.
        $scriptVersionAtom->link($result['adl'], 'content[ScriptVersion*ScriptContent]')->add();
    } else {
        $ee->getLogger()->warning("DaemonAtlasImport: import failed: " . json_encode($result['diagnostics'] ?? $resp));
    }
});
