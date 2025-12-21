<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1BulkDeleteFeedbackLabelsMetadata extends \Google\Collection
{
  protected $collection_key = 'partialErrors';
  protected $partialErrorsType = GoogleRpcStatus::class;
  protected $partialErrorsDataType = 'array';
  protected $requestType = GoogleCloudContactcenterinsightsV1alpha1BulkDeleteFeedbackLabelsRequest::class;
  protected $requestDataType = '';

  
  public function setPartialErrors($partialErrors)
  {
    $this->partialErrors = $partialErrors;
  }
  
  public function getPartialErrors()
  {
    return $this->partialErrors;
  }
  
  public function setRequest(GoogleCloudContactcenterinsightsV1alpha1BulkDeleteFeedbackLabelsRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1BulkDeleteFeedbackLabelsMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1BulkDeleteFeedbackLabelsMetadata');
