<?php
// functions.php - reusable helper functions only (no HTML, no data, no output)

// Number -> text: 6 => "6 weeks", 1 => "1 week"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keep only the courses at one level (array_filter = keep some)
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Build "Title (Length)" lines (array_map = change each one)
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
    $courses
  );
}

// Add up all course lengths into one number (array_reduce = combine)
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}