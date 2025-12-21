<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1OptimizedStats extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "response" => "Response",
  ];
  protected $responseType = GoogleCloudApigeeV1OptimizedStatsResponse::class;
  protected $responseDataType = '';

  
  public function setResponse(GoogleCloudApigeeV1OptimizedStatsResponse $response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(GoogleCloudApigeeV1OptimizedStats::class, 'Google_Service_Apigee_GoogleCloudApigeeV1OptimizedStats');
