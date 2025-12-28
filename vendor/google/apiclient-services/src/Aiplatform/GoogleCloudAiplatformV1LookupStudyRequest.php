<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1LookupStudyRequest extends \Google\Model
{
  
  public $displayName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(GoogleCloudAiplatformV1LookupStudyRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1LookupStudyRequest');
