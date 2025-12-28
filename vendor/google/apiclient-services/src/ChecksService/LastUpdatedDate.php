<?php


namespace Google\Service\ChecksService;

class LastUpdatedDate extends \Google\Model
{
  
  public $endOffset;
  protected $lastUpdatedDateType = Date::class;
  protected $lastUpdatedDateDataType = '';
  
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
  
  public function setLastUpdatedDate(Date $lastUpdatedDate)
  {
    $this->lastUpdatedDate = $lastUpdatedDate;
  }
  
  public function getLastUpdatedDate()
  {
    return $this->lastUpdatedDate;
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


class_alias(LastUpdatedDate::class, 'Google_Service_ChecksService_LastUpdatedDate');
