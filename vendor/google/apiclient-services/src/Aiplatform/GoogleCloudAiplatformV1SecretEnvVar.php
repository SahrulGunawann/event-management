<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SecretEnvVar extends \Google\Model
{
  
  public $name;
  protected $secretRefType = GoogleCloudAiplatformV1SecretRef::class;
  protected $secretRefDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecretRef(GoogleCloudAiplatformV1SecretRef $secretRef)
  {
    $this->secretRef = $secretRef;
  }
  
  public function getSecretRef()
  {
    return $this->secretRef;
  }
}


class_alias(GoogleCloudAiplatformV1SecretEnvVar::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SecretEnvVar');
