<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1ChromeAppPermission extends \Google\Model
{
  
  public $accessUserData;
  
  public $documentationUri;
  
  public $type;

  
  public function setAccessUserData($accessUserData)
  {
    $this->accessUserData = $accessUserData;
  }
  
  public function getAccessUserData()
  {
    return $this->accessUserData;
  }
  
  public function setDocumentationUri($documentationUri)
  {
    $this->documentationUri = $documentationUri;
  }
  
  public function getDocumentationUri()
  {
    return $this->documentationUri;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleChromeManagementV1ChromeAppPermission::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1ChromeAppPermission');
