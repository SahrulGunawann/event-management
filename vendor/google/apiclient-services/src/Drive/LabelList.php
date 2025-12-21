<?php


namespace Google\Service\Drive;

class LabelList extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $kind;
  protected $labelsType = Label::class;
  protected $labelsDataType = 'array';
  
  public $nextPageToken;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(LabelList::class, 'Google_Service_Drive_LabelList');
