<?php


namespace Google\Service\ChecksService;

class PolicyDataTypeAnnotation extends \Google\Model
{
  
  public $dataType;
  
  public $endOffset;
  
  public $score;
  
  public $startOffset;
  
  public $textContent;

  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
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


class_alias(PolicyDataTypeAnnotation::class, 'Google_Service_ChecksService_PolicyDataTypeAnnotation');
