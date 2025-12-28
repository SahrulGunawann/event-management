<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleCloudRetailV2UpdateGenerativeQuestionConfigRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsRequest');
