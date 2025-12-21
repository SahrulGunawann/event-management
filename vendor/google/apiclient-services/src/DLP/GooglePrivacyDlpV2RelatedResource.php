<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RelatedResource extends \Google\Model
{
  
  public $fullResource;

  
  public function setFullResource($fullResource)
  {
    $this->fullResource = $fullResource;
  }
  
  public function getFullResource()
  {
    return $this->fullResource;
  }
}


class_alias(GooglePrivacyDlpV2RelatedResource::class, 'Google_Service_DLP_GooglePrivacyDlpV2RelatedResource');
