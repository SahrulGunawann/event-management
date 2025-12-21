<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ImageLocation extends \Google\Collection
{
  protected $collection_key = 'boundingBoxes';
  protected $boundingBoxesType = GooglePrivacyDlpV2BoundingBox::class;
  protected $boundingBoxesDataType = 'array';

  
  public function setBoundingBoxes($boundingBoxes)
  {
    $this->boundingBoxes = $boundingBoxes;
  }
  
  public function getBoundingBoxes()
  {
    return $this->boundingBoxes;
  }
}


class_alias(GooglePrivacyDlpV2ImageLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2ImageLocation');
