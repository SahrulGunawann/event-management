<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ColabImage extends \Google\Model
{
  
  public $description;
  
  public $releaseName;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setReleaseName($releaseName)
  {
    $this->releaseName = $releaseName;
  }
  
  public function getReleaseName()
  {
    return $this->releaseName;
  }
}


class_alias(GoogleCloudAiplatformV1ColabImage::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ColabImage');
