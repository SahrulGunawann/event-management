<?php


namespace Google\Service\Forms;

class CreateItemResponse extends \Google\Collection
{
  protected $collection_key = 'questionId';
  
  public $itemId;
  
  public $questionId;

  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setQuestionId($questionId)
  {
    $this->questionId = $questionId;
  }
  
  public function getQuestionId()
  {
    return $this->questionId;
  }
}


class_alias(CreateItemResponse::class, 'Google_Service_Forms_CreateItemResponse');
