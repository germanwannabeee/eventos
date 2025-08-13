const fs = require('fs');
const path = require('path');
const assert = require('assert');

const dbFolderPath = path.join(__dirname, 'db');
const eventsPath = path.join(dbFolderPath, 'events.json');
const usersPath = path.join(dbFolderPath, 'users.json');
const categoriesPath = path.join(dbFolderPath, 'categories.json');

function runVerification() {
  console.log('Running data verification...');

  try {
    // Verify events.json
    const eventsData = fs.readFileSync(eventsPath, 'utf8');
    const events = JSON.parse(eventsData);
    assert(Array.isArray(events), 'events.json should contain an array.');
    assert(events.length > 0, 'events.json should not be empty.');
    assert.strictEqual(events[0].title, 'After Party Techno', 'First event title is incorrect.');
    console.log('✅ events.json verified.');

    // Verify users.json
    const usersData = fs.readFileSync(usersPath, 'utf8');
    const users = JSON.parse(usersData);
    assert(Array.isArray(users), 'users.json should contain an array.');
    assert(users.length > 0, 'users.json should not be empty.');
    assert.strictEqual(users[0].name, 'Juan Pérez', 'First user name is incorrect.');
    console.log('✅ users.json verified.');

    // Verify categories.json
    const categoriesData = fs.readFileSync(categoriesPath, 'utf8');
    const categories = JSON.parse(categoriesData);
    assert(Array.isArray(categories), 'categories.json should contain an array.');
    assert(categories.length > 0, 'categories.json should not be empty.');
    assert.strictEqual(categories[0].name, 'Música', 'First category name is incorrect.');
    console.log('✅ categories.json verified.');

  } catch (error) {
    console.error('❌ Data verification failed:', error.message);
    process.exit(1);
  }

  console.log('All data files verified successfully!');
}

runVerification();
