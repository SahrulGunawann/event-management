<?php


namespace Google\Service\Gmail;

class FilterCriteria extends \Google\Model
{
  public const SIZE_COMPARISON_unspecified = 'unspecified';
  
  public const SIZE_COMPARISON_smaller = 'smaller';
  
  public const SIZE_COMPARISON_larger = 'larger';
  
  public $excludeChats;
  
  public $from;
  
  public $hasAttachment;
  
  public $negatedQuery;
  
  public $query;
  
  public $size;
  
  public $sizeComparison;
  
  public $subject;
  
  public $to;

  
  public function setExcludeChats($excludeChats)
  {
    $this->excludeChats = $excludeChats;
  }
  
  public function getExcludeChats()
  {
    return $this->excludeChats;
  }
  
  public function setFrom($from)
  {
    $this->from = $from;
  }
  
  public function getFrom()
  {
    return $this->from;
  }
  
  public function setHasAttachment($hasAttachment)
  {
    $this->hasAttachment = $hasAttachment;
  }
  
  public function getHasAttachment()
  {
    return $this->hasAttachment;
  }
  
  public function setNegatedQuery($negatedQuery)
  {
    $this->negatedQuery = $negatedQuery;
  }
  
  public function getNegatedQuery()
  {
    return $this->negatedQuery;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setSizeComparison($sizeComparison)
  {
    $this->sizeComparison = $sizeComparison;
  }
  
  public function getSizeComparison()
  {
    return $this->sizeComparison;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
  
  public function setTo($to)
  {
    $this->to = $to;
  }
  
  public function getTo()
  {
    return $this->to;
  }
}


class_alias(FilterCriteria::class, 'Google_Service_Gmail_FilterCriteria');
