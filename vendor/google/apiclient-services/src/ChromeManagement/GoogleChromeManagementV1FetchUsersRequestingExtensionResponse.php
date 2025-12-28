<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1FetchUsersRequestingExtensionResponse extends \Google\Collection
{
  protected $collection_key = 'userDetails';
  
  public $nextPageToken;
  
  public $totalSize;
  protected $userDetailsType = GoogleChromeManagementV1UserRequestingExtensionDetails::class;
  protected $userDetailsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
  
  public function setUserDetails($userDetails)
  {
    $this->userDetails = $userDetails;
  }
  
  public function getUserDetails()
  {
    return $this->userDetails;
  }
}


class_alias(GoogleChromeManagementV1FetchUsersRequestingExtensionResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1FetchUsersRequestingExtensionResponse');
