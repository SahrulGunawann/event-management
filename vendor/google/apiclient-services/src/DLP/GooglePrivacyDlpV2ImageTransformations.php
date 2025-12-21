<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ImageTransformations extends \Google\Collection
{
  protected $collection_key = 'transforms';
  protected $transformsType = GooglePrivacyDlpV2ImageTransformation::class;
  protected $transformsDataType = 'array';

  
  public function setTransforms($transforms)
  {
    $this->transforms = $transforms;
  }
  
  public function getTransforms()
  {
    return $this->transforms;
  }
}


class_alias(GooglePrivacyDlpV2ImageTransformations::class, 'Google_Service_DLP_GooglePrivacyDlpV2ImageTransformations');
