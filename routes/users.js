const express = require('express');
const router = express.Router();
const fs = require('fs');
const path = require('path');
const { v4: uuidv4 } = require('uuid');

const dbFolderPath = path.join(__dirname, '..', 'db');
const usersPath = path.join(dbFolderPath, 'users.json');

// Helper functions (could be refactored into a module)
const readData = (filePath) => {
  try {
    const data = fs.readFileSync(filePath, 'utf8');
    return JSON.parse(data);
  } catch (error) {
    console.error(`Error reading file from path: ${filePath}`, error);
    return [];
  }
};

const writeData = (filePath, data) => {
  try {
    fs.writeFileSync(filePath, JSON.stringify(data, null, 2), 'utf8');
  } catch (error) {
    console.error(`Error writing file to path: ${filePath}`, error);
  }
};

// GET all users
router.get('/', (req, res) => {
  const users = readData(usersPath);
  // Never send password hashes to client
  const usersWithoutPasswords = users.map(user => {
    const { password, ...userWithoutPassword } = user;
    return userWithoutPassword;
  });
  res.json(usersWithoutPasswords);
});

// GET a single user by ID
router.get('/:id', (req, res) => {
  const users = readData(usersPath);
  const user = users.find(u => u.id === req.params.id);
  if (user) {
    const { password, ...userWithoutPassword } = user;
    res.json(userWithoutPassword);
  } else {
    res.status(404).send('User not found');
  }
});

// POST a new user (registration)
// In a real app, you'd hash the password here
router.post('/', (req, res) => {
  const users = readData(usersPath);
  const newUser = {
    id: uuidv4(),
    ...req.body
    // Add password hashing here, e.g., using bcrypt
  };
  users.push(newUser);
  writeData(usersPath, users);
  const { password, ...userWithoutPassword } = newUser;
  res.status(201).json(userWithoutPassword);
});

module.exports = router;
