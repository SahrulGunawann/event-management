<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1ReportStatusRequest extends \Google\Model
{
  
  public $requestId;
  protected $resourceInfoType = GoogleCloudBeyondcorpAppconnectorsV1ResourceInfo::class;
  protected $resourceInfoDataType = '';
  
  public $validateOnly;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setResourceInfo(GoogleCloudBeyondcorpAppconnectorsV1ResourceInfo $resourceInfo)
  {
    $this->resourceInfo = $resourceInfo;
  }
  
  public function getResourceInfo()
  {
    return $this->resourceInfo;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectorsV1ReportStatusRequest::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1ReportStatusRequest');
