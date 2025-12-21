<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainBulkDeleteFeedbackLabelsMetadata extends \Google\Collection
{
  protected $collection_key = 'partialErrors';
  protected $partialErrorsType = GoogleRpcStatus::class;
  protected $partialErrorsDataType = 'array';
  protected $requestType = GoogleCloudContactcenterinsightsV1mainBulkDeleteFeedbackLabelsRequest::class;
  protected $requestDataType = '';

  
  public function setPartialErrors($partialErrors)
  {
    $this->partialErrors = $partialErrors;
  }
  
  public function getPartialErrors()
  {
    return $this->partialErrors;
  }
  
  public function setRequest(GoogleCloudContactcenterinsightsV1mainBulkDeleteFeedbackLabelsRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainBulkDeleteFeedbackLabelsMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainBulkDeleteFeedbackLabelsMetadata');
