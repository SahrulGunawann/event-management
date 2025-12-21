<?php


namespace Google\Service\ChecksService;

class PolicySectionAnnotation extends \Google\Model
{
  
  public $endOffset;
  
  public $score;
  
  public $sectionType;
  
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
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setSectionType($sectionType)
  {
    $this->sectionType = $sectionType;
  }
  
  public function getSectionType()
  {
    return $this->sectionType;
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


class_alias(PolicySectionAnnotation::class, 'Google_Service_ChecksService_PolicySectionAnnotation');
