
import http from 'k6/http';
import { Counter } from 'k6/metrics';
import exec from 'k6/execution';

const created = new Counter('submissions_created');
const duplicates = new Counter('duplicate_submissions');
const errors = new Counter('request_errors');

export const options = {
    scenarios: {
        submission_load_test: {
            executor: 'shared-iterations',
            vus: 50,
            iterations: 100000,
            maxDuration: '30m',
        },
    },
    discardResponseBodies: true,
};

const BASE_URL =
    'http://submission-api.test/api/submissions';

export default function () {

    // Get globally unique iteration number
    const iteration = exec.scenario.iterationInTest;

    // Generate 80,000 unique keys
    // Reuse 20,000 existing keys
    const keyNumber = iteration < 80000
        ? iteration
        : iteration - 80000;

    const payload = {
        form_id: 'load-test',
        idempotency_key: `load-${keyNumber}`,
        email: `user${keyNumber}@example.com`,
        data: {
            name: `User ${keyNumber}`,
            message: 'Load testing submission'
        }
    };

    const params = {
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        timeout: '60s',
    };

    const response = http.post(
        BASE_URL,
        JSON.stringify(payload),
        params
    );

    if (response.status === 201) {

        created.add(1);

    } else if (response.status === 200) {

        duplicates.add(1);

    } else {

        errors.add(1);

        console.error(
            `Request failed: ${response.status}`
        );
    }
}
