<?php


namespace Google\Service\OSConfig;

class ListPatchJobInstanceDetailsResponse extends \Google\Collection
{
  protected $collection_key = 'patchJobInstanceDetails';
  
  public $nextPageToken;
  protected $patchJobInstanceDetailsType = PatchJobInstanceDetails::class;
  protected $patchJobInstanceDetailsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPatchJobInstanceDetails($patchJobInstanceDetails)
  {
    $this->patchJobInstanceDetails = $patchJobInstanceDetails;
  }
  
  public function getPatchJobInstanceDetails()
  {
    return $this->patchJobInstanceDetails;
  }
}


class_alias(ListPatchJobInstanceDetailsResponse::class, 'Google_Service_OSConfig_ListPatchJobInstanceDetailsResponse');
