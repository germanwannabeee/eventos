const express = require('express');
const router = express.Router();
const fs = require('fs');
const path = require('path');

const dbFolderPath = path.join(__dirname, '..', 'db');
const categoriesPath = path.join(dbFolderPath, 'categories.json');

// Helper function
const readData = (filePath) => {
  try {
    const data = fs.readFileSync(filePath, 'utf8');
    return JSON.parse(data);
  } catch (error) {
    console.error(`Error reading file from path: ${filePath}`, error);
    return [];
  }
};

// GET all categories
router.get('/', (req, res) => {
  const categories = readData(categoriesPath);
  res.json(categories);
});

module.exports = router;
