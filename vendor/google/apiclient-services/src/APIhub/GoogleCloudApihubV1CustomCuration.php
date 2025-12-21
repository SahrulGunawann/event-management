<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1CustomCuration extends \Google\Model
{
  
  public $curation;

  
  public function setCuration($curation)
  {
    $this->curation = $curation;
  }
  
  public function getCuration()
  {
    return $this->curation;
  }
}


class_alias(GoogleCloudApihubV1CustomCuration::class, 'Google_Service_APIhub_GoogleCloudApihubV1CustomCuration');
