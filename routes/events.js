const express = require('express');
const router = express.Router();
const fs = require('fs');
const path = require('path');
const { v4: uuidv4 } = require('uuid');

const dbFolderPath = path.join(__dirname, '..', 'db');
const eventsPath = path.join(dbFolderPath, 'events.json');

// Helper function to read data from JSON file
const readData = (filePath) => {
  try {
    const data = fs.readFileSync(filePath, 'utf8');
    return JSON.parse(data);
  } catch (error) {
    console.error(`Error reading file from path: ${filePath}`, error);
    return [];
  }
};

// Helper function to write data to JSON file
const writeData = (filePath, data) => {
  try {
    fs.writeFileSync(filePath, JSON.stringify(data, null, 2), 'utf8');
  } catch (error) {
    console.error(`Error writing file to path: ${filePath}`, error);
  }
};

// GET all events
router.get('/', (req, res) => {
  const events = readData(eventsPath);
  res.json(events);
});

// GET a single event by ID
router.get('/:id', (req, res) => {
  const events = readData(eventsPath);
  const event = events.find(e => e.id === req.params.id);
  if (event) {
    res.json(event);
  } else {
    res.status(404).send('Event not found');
  }
});

// POST a new event
router.post('/', (req, res) => {
  const events = readData(eventsPath);
  const newEvent = {
    id: uuidv4(),
    ...req.body
  };
  events.push(newEvent);
  writeData(eventsPath, events);
  res.status(201).json(newEvent);
});

// PUT (update) an event by ID
router.put('/:id', (req, res) => {
  let events = readData(eventsPath);
  const eventIndex = events.findIndex(e => e.id === req.params.id);
  if (eventIndex !== -1) {
    const updatedEvent = { ...events[eventIndex], ...req.body };
    events[eventIndex] = updatedEvent;
    writeData(eventsPath, events);
    res.json(updatedEvent);
  } else {
    res.status(404).send('Event not found');
  }
});

// DELETE an event by ID
router.delete('/:id', (req, res) => {
  let events = readData(eventsPath);
  const eventIndex = events.findIndex(e => e.id === req.params.id);
  if (eventIndex !== -1) {
    events.splice(eventIndex, 1);
    writeData(eventsPath, events);
    res.status(204).send();
  } else {
    res.status(404).send('Event not found');
  }
});

module.exports = router;
