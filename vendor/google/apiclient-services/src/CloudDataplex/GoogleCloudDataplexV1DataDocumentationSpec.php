<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDocumentationSpec extends \Google\Model
{
  
  public $catalogPublishingEnabled;

  
  public function setCatalogPublishingEnabled($catalogPublishingEnabled)
  {
    $this->catalogPublishingEnabled = $catalogPublishingEnabled;
  }
  
  public function getCatalogPublishingEnabled()
  {
    return $this->catalogPublishingEnabled;
  }
}


class_alias(GoogleCloudDataplexV1DataDocumentationSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDocumentationSpec');
