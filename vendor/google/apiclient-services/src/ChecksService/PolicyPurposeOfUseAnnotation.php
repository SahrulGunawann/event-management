<?php


namespace Google\Service\ChecksService;

class PolicyPurposeOfUseAnnotation extends \Google\Model
{
  
  public $endOffset;
  
  public $purposeOfUse;
  
  public $score;
  
  public $startOffset;
  
  public $textContent;

  
  public function setEndOffset($endOffset)
  {
    $this->endOffset = $endOffset;
  }
  
  public function getEndOffset()
  {
    return $this->endOffset;
  }
  
  public function setPurposeOfUse($purposeOfUse)
  {
    $this->purposeOfUse = $purposeOfUse;
  }
  
  public function getPurposeOfUse()
  {
    return $this->purposeOfUse;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setStartOffset($startOffset)
  {
    $this->startOffset = $startOffset;
  }
  
  public function getStartOffset()
  {
    return $this->startOffset;
  }
  
  public function setTextContent($textContent)
  {
    $this->textContent = $textContent;
  }
  
  public function getTextContent()
  {
    return $this->textContent;
  }
}


class_alias(PolicyPurposeOfUseAnnotation::class, 'Google_Service_ChecksService_PolicyPurposeOfUseAnnotation');
