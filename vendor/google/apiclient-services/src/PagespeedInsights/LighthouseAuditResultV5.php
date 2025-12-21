<?php


namespace Google\Service\PagespeedInsights;

class LighthouseAuditResultV5 extends \Google\Model
{
  
  public $description;
  
  public $details;
  
  public $displayValue;
  
  public $errorMessage;
  
  public $explanation;
  
  public $id;
  protected $metricSavingsType = MetricSavings::class;
  protected $metricSavingsDataType = '';
  
  public $numericUnit;
  
  public $numericValue;
  
  public $score;
  
  public $scoreDisplayMode;
  
  public $title;
  
  public $warnings;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setDisplayValue($displayValue)
  {
    $this->displayValue = $displayValue;
  }
  
  public function getDisplayValue()
  {
    return $this->displayValue;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMetricSavings(MetricSavings $metricSavings)
  {
    $this->metricSavings = $metricSavings;
  }
  
  public function getMetricSavings()
  {
    return $this->metricSavings;
  }
  
  public function setNumericUnit($numericUnit)
  {
    $this->numericUnit = $numericUnit;
  }
  
  public function getNumericUnit()
  {
    return $this->numericUnit;
  }
  public function setNumericValue($numericValue)
  {
    $this->numericValue = $numericValue;
  }
  public function getNumericValue()
  {
    return $this->numericValue;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setScoreDisplayMode($scoreDisplayMode)
  {
    $this->scoreDisplayMode = $scoreDisplayMode;
  }
  
  public function getScoreDisplayMode()
  {
    return $this->scoreDisplayMode;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(LighthouseAuditResultV5::class, 'Google_Service_PagespeedInsights_LighthouseAuditResultV5');
