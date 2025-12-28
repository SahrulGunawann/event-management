<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagManagedDbConfig extends \Google\Model
{
  protected $basicType = GoogleCloudAiplatformV1RagManagedDbConfigBasic::class;
  protected $basicDataType = '';
  protected $scaledType = GoogleCloudAiplatformV1RagManagedDbConfigScaled::class;
  protected $scaledDataType = '';
  protected $unprovisionedType = GoogleCloudAiplatformV1RagManagedDbConfigUnprovisioned::class;
  protected $unprovisionedDataType = '';

  
  public function setBasic(GoogleCloudAiplatformV1RagManagedDbConfigBasic $basic)
  {
    $this->basic = $basic;
  }
  
  public function getBasic()
  {
    return $this->basic;
  }
  
  public function setScaled(GoogleCloudAiplatformV1RagManagedDbConfigScaled $scaled)
  {
    $this->scaled = $scaled;
  }
  
  public function getScaled()
  {
    return $this->scaled;
  }
  
  public function setUnprovisioned(GoogleCloudAiplatformV1RagManagedDbConfigUnprovisioned $unprovisioned)
  {
    $this->unprovisioned = $unprovisioned;
  }
  
  public function getUnprovisioned()
  {
    return $this->unprovisioned;
  }
}


class_alias(GoogleCloudAiplatformV1RagManagedDbConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagManagedDbConfig');
