<?php


namespace Google\Service\Gmail;

class ListLabelsResponse extends \Google\Collection
{
  protected $collection_key = 'labels';
  protected $labelsType = Label::class;
  protected $labelsDataType = 'array';

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(ListLabelsResponse::class, 'Google_Service_Gmail_ListLabelsResponse');
