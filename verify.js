const assert = require('assert');
const fs = 'fs';
const path = 'path';
const eventsRouter = require('./routes/events');

// Mock request and response objects
const mockRequest = (params = {}, body = {}) => ({
  params,
  body,
});

const mockResponse = () => {
  const res = {};
  res.status = (statusCode) => {
    res.statusCode = statusCode;
    return res;
  };
  res.json = (jsonData) => {
    res.jsonData = jsonData;
    return res;
  };
  res.send = (data) => {
    res.sentData = data;
    return res;
  };
  return res;
};

// --- Test Suite ---

async function runTests() {
  console.log('Running verification tests...');

  try {
    // Test 1: GET /api/events
    const req = mockRequest();
    const res = mockResponse();

    // We need to find the handler for GET '/'. It's the first one in the stack for the base route.
    const getEventsHandler = eventsRouter.stack.find(layer => layer.route.path === '/' && layer.route.methods.get).route.stack[0].handle;

    await getEventsHandler(req, res);

    const eventsData = require('./db/events.json');
    assert.deepStrictEqual(res.jsonData, eventsData, 'Test Failed: GET /api/events should return all events.');
    console.log('✅ Test Passed: GET /api/events returns correct data.');

  } catch (error) {
    console.error('❌ Test Failed:', error.message);
    process.exit(1); // Exit with error code if a test fails
  }

  console.log('All verification tests passed!');
}

runTests();
