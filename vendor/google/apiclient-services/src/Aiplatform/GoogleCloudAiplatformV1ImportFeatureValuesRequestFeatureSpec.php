<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportFeatureValuesRequestFeatureSpec extends \Google\Model
{
  
  public $id;
  
  public $sourceField;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSourceField($sourceField)
  {
    $this->sourceField = $sourceField;
  }
  
  public function getSourceField()
  {
    return $this->sourceField;
  }
}


class_alias(GoogleCloudAiplatformV1ImportFeatureValuesRequestFeatureSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportFeatureValuesRequestFeatureSpec');
