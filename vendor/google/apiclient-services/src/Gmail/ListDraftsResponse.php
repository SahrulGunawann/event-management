<?php


namespace Google\Service\Gmail;

class ListDraftsResponse extends \Google\Collection
{
  protected $collection_key = 'drafts';
  protected $draftsType = Draft::class;
  protected $draftsDataType = 'array';
  
  public $nextPageToken;
  
  public $resultSizeEstimate;

  
  public function setDrafts($drafts)
  {
    $this->drafts = $drafts;
  }
  
  public function getDrafts()
  {
    return $this->drafts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResultSizeEstimate($resultSizeEstimate)
  {
    $this->resultSizeEstimate = $resultSizeEstimate;
  }
  
  public function getResultSizeEstimate()
  {
    return $this->resultSizeEstimate;
  }
}


class_alias(ListDraftsResponse::class, 'Google_Service_Gmail_ListDraftsResponse');
