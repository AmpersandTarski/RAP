'use strict';

// Runs in the test context (setupFilesAfterEnv), once per journey file.
const config = require('../config');

// Give a whole journey enough room (navigation + several element waits).
jest.setTimeout(config.timeouts.navigation + 6 * config.timeouts.element + 30000);
