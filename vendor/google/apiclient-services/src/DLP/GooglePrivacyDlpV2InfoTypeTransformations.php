<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InfoTypeTransformations extends \Google\Collection
{
  protected $collection_key = 'transformations';
  protected $transformationsType = GooglePrivacyDlpV2InfoTypeTransformation::class;
  protected $transformationsDataType = 'array';

  
  public function setTransformations($transformations)
  {
    $this->transformations = $transformations;
  }
  
  public function getTransformations()
  {
    return $this->transformations;
  }
}


class_alias(GooglePrivacyDlpV2InfoTypeTransformations::class, 'Google_Service_DLP_GooglePrivacyDlpV2InfoTypeTransformations');
