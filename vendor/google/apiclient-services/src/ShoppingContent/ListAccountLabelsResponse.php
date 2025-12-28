<?php


namespace Google\Service\ShoppingContent;

class ListAccountLabelsResponse extends \Google\Collection
{
  protected $collection_key = 'accountLabels';
  protected $accountLabelsType = AccountLabel::class;
  protected $accountLabelsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAccountLabels($accountLabels)
  {
    $this->accountLabels = $accountLabels;
  }
  
  public function getAccountLabels()
  {
    return $this->accountLabels;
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


class_alias(ListAccountLabelsResponse::class, 'Google_Service_ShoppingContent_ListAccountLabelsResponse');
