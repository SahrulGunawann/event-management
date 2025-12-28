<?php


namespace Google\Service\CloudTalentSolution;

class SpellingCorrection extends \Google\Model
{
  
  public $corrected;
  
  public $correctedHtml;
  
  public $correctedText;

  
  public function setCorrected($corrected)
  {
    $this->corrected = $corrected;
  }
  
  public function getCorrected()
  {
    return $this->corrected;
  }
  
  public function setCorrectedHtml($correctedHtml)
  {
    $this->correctedHtml = $correctedHtml;
  }
  
  public function getCorrectedHtml()
  {
    return $this->correctedHtml;
  }
  
  public function setCorrectedText($correctedText)
  {
    $this->correctedText = $correctedText;
  }
  
  public function getCorrectedText()
  {
    return $this->correctedText;
  }
}


class_alias(SpellingCorrection::class, 'Google_Service_CloudTalentSolution_SpellingCorrection');
