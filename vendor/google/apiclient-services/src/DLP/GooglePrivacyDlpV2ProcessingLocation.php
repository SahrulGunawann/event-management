<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ProcessingLocation extends \Google\Model
{
  protected $documentFallbackLocationType = GooglePrivacyDlpV2DocumentFallbackLocation::class;
  protected $documentFallbackLocationDataType = '';
  protected $imageFallbackLocationType = GooglePrivacyDlpV2ImageFallbackLocation::class;
  protected $imageFallbackLocationDataType = '';

  
  public function setDocumentFallbackLocation(GooglePrivacyDlpV2DocumentFallbackLocation $documentFallbackLocation)
  {
    $this->documentFallbackLocation = $documentFallbackLocation;
  }
  
  public function getDocumentFallbackLocation()
  {
    return $this->documentFallbackLocation;
  }
  
  public function setImageFallbackLocation(GooglePrivacyDlpV2ImageFallbackLocation $imageFallbackLocation)
  {
    $this->imageFallbackLocation = $imageFallbackLocation;
  }
  
  public function getImageFallbackLocation()
  {
    return $this->imageFallbackLocation;
  }
}


class_alias(GooglePrivacyDlpV2ProcessingLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2ProcessingLocation');
