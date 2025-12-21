<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1InitializeEncryptionSpecRequest extends \Google\Model
{
  protected $encryptionSpecType = GoogleCloudContactcenterinsightsV1alpha1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';

  
  public function setEncryptionSpec(GoogleCloudContactcenterinsightsV1alpha1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1InitializeEncryptionSpecRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1InitializeEncryptionSpecRequest');
