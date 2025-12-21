<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelBaseModelSource extends \Google\Model
{
  protected $genieSourceType = GoogleCloudAiplatformV1GenieSource::class;
  protected $genieSourceDataType = '';
  protected $modelGardenSourceType = GoogleCloudAiplatformV1ModelGardenSource::class;
  protected $modelGardenSourceDataType = '';

  
  public function setGenieSource(GoogleCloudAiplatformV1GenieSource $genieSource)
  {
    $this->genieSource = $genieSource;
  }
  
  public function getGenieSource()
  {
    return $this->genieSource;
  }
  
  public function setModelGardenSource(GoogleCloudAiplatformV1ModelGardenSource $modelGardenSource)
  {
    $this->modelGardenSource = $modelGardenSource;
  }
  
  public function getModelGardenSource()
  {
    return $this->modelGardenSource;
  }
}


class_alias(GoogleCloudAiplatformV1ModelBaseModelSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelBaseModelSource');
