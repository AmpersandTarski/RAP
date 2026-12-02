
## Build rap4-user-prototype image

> `docker build -t ampersandtarski/rap4-user-prototype:<version here> .`

## Opstarten container using rap4-user-prototype

NOTE! Backticks need to be escaped when used in windows powershell. Therefore double backticks `` are used in command argument below. A single backtick is needed in the Host() argument.

```txt
cat test.adl | docker run --name user123 --rm -i -a stdin --network proxy -e AMPERSAND_DBHOST=db -e AMPERSAND_DBNAME=user123 -l traefik.enable=true -l traefik.http.routers.user123-insecure.rule="Host(``user123.rap.cs.ou.nl``) || Host(``user123.localhost``)" -l user-prototype rap4-user-prototype
```

Also run the following command to attach the new container to the database network. Unfortunately we cannot attach to two networks in docker run command at the same time.

```txt
docker network connect rap_db user123
```

## Stop container for specific user

If no container exists with name=user123, docker gives an error. This is not a problem. Just ignore.
> `docker container stop $(docker container ls -q --filter name=user123)`
or
> `docker rm -f user123`

## Stop user prototype containers

> `docker container stop $(docker container ls -q --filter label=user-prototype)`