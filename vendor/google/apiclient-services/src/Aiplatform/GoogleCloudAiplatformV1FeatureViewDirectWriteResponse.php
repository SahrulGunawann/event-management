<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewDirectWriteResponse extends \Google\Collection
{
  protected $collection_key = 'writeResponses';
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';
  protected $writeResponsesType = GoogleCloudAiplatformV1FeatureViewDirectWriteResponseWriteResponse::class;
  protected $writeResponsesDataType = 'array';

  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setWriteResponses($writeResponses)
  {
    $this->writeResponses = $writeResponses;
  }
  
  public function getWriteResponses()
  {
    return $this->writeResponses;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewDirectWriteResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewDirectWriteResponse');
