<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSafetyRating extends \Google\Model
{
  
  public const CATEGORY_HARM_CATEGORY_UNSPECIFIED = 'HARM_CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_HARM_CATEGORY_HATE_SPEECH = 'HARM_CATEGORY_HATE_SPEECH';
  
  public const CATEGORY_HARM_CATEGORY_DANGEROUS_CONTENT = 'HARM_CATEGORY_DANGEROUS_CONTENT';
  
  public const CATEGORY_HARM_CATEGORY_HARASSMENT = 'HARM_CATEGORY_HARASSMENT';
  
  public const CATEGORY_HARM_CATEGORY_SEXUALLY_EXPLICIT = 'HARM_CATEGORY_SEXUALLY_EXPLICIT';
  
  public const CATEGORY_HARM_CATEGORY_CIVIC_INTEGRITY = 'HARM_CATEGORY_CIVIC_INTEGRITY';
  
  public const PROBABILITY_HARM_PROBABILITY_UNSPECIFIED = 'HARM_PROBABILITY_UNSPECIFIED';
  
  public const PROBABILITY_NEGLIGIBLE = 'NEGLIGIBLE';
  
  public const PROBABILITY_LOW = 'LOW';
  
  public const PROBABILITY_MEDIUM = 'MEDIUM';
  
  public const PROBABILITY_HIGH = 'HIGH';
  
  public const SEVERITY_HARM_SEVERITY_UNSPECIFIED = 'HARM_SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_HARM_SEVERITY_NEGLIGIBLE = 'HARM_SEVERITY_NEGLIGIBLE';
  
  public const SEVERITY_HARM_SEVERITY_LOW = 'HARM_SEVERITY_LOW';
  
  public const SEVERITY_HARM_SEVERITY_MEDIUM = 'HARM_SEVERITY_MEDIUM';
  
  public const SEVERITY_HARM_SEVERITY_HIGH = 'HARM_SEVERITY_HIGH';
  
  public $blocked;
  
  public $category;
  
  public $probability;
  
  public $probabilityScore;
  
  public $severity;
  
  public $severityScore;

  
  public function setBlocked($blocked)
  {
    $this->blocked = $blocked;
  }
  
  public function getBlocked()
  {
    return $this->blocked;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setProbability($probability)
  {
    $this->probability = $probability;
  }
  
  public function getProbability()
  {
    return $this->probability;
  }
  
  public function setProbabilityScore($probabilityScore)
  {
    $this->probabilityScore = $probabilityScore;
  }
  
  public function getProbabilityScore()
  {
    return $this->probabilityScore;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setSeverityScore($severityScore)
  {
    $this->severityScore = $severityScore;
  }
  
  public function getSeverityScore()
  {
    return $this->severityScore;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSafetyRating::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSafetyRating');
