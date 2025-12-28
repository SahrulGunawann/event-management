<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1FetchAdditionalSpecContentResponse extends \Google\Model
{
  protected $additionalSpecContentType = GoogleCloudApihubV1AdditionalSpecContent::class;
  protected $additionalSpecContentDataType = '';

  
  public function setAdditionalSpecContent(GoogleCloudApihubV1AdditionalSpecContent $additionalSpecContent)
  {
    $this->additionalSpecContent = $additionalSpecContent;
  }
  
  public function getAdditionalSpecContent()
  {
    return $this->additionalSpecContent;
  }
}


class_alias(GoogleCloudApihubV1FetchAdditionalSpecContentResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1FetchAdditionalSpecContentResponse');
