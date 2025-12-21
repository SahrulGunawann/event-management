<?php


namespace Google\Service\Networkconnectivity;

class ListInternalRangesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $internalRangesType = InternalRange::class;
  protected $internalRangesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setInternalRanges($internalRanges)
  {
    $this->internalRanges = $internalRanges;
  }
  
  public function getInternalRanges()
  {
    return $this->internalRanges;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListInternalRangesResponse::class, 'Google_Service_Networkconnectivity_ListInternalRangesResponse');
