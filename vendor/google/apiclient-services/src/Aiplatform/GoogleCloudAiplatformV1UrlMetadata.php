<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UrlMetadata extends \Google\Model
{
  
  public const URL_RETRIEVAL_STATUS_URL_RETRIEVAL_STATUS_UNSPECIFIED = 'URL_RETRIEVAL_STATUS_UNSPECIFIED';
  
  public const URL_RETRIEVAL_STATUS_URL_RETRIEVAL_STATUS_SUCCESS = 'URL_RETRIEVAL_STATUS_SUCCESS';
  
  public const URL_RETRIEVAL_STATUS_URL_RETRIEVAL_STATUS_ERROR = 'URL_RETRIEVAL_STATUS_ERROR';
  
  public $retrievedUrl;
  
  public $urlRetrievalStatus;

  
  public function setRetrievedUrl($retrievedUrl)
  {
    $this->retrievedUrl = $retrievedUrl;
  }
  
  public function getRetrievedUrl()
  {
    return $this->retrievedUrl;
  }
  
  public function setUrlRetrievalStatus($urlRetrievalStatus)
  {
    $this->urlRetrievalStatus = $urlRetrievalStatus;
  }
  
  public function getUrlRetrievalStatus()
  {
    return $this->urlRetrievalStatus;
  }
}


class_alias(GoogleCloudAiplatformV1UrlMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UrlMetadata');
