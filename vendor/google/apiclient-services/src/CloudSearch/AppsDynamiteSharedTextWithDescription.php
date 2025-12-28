<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedTextWithDescription extends \Google\Collection
{
  protected $collection_key = 'textSegmentsWithDescription';
  
  public $textBody;
  protected $textSegmentsWithDescriptionType = AppsDynamiteSharedTextSegmentsWithDescription::class;
  protected $textSegmentsWithDescriptionDataType = 'array';

  
  public function setTextBody($textBody)
  {
    $this->textBody = $textBody;
  }
  
  public function getTextBody()
  {
    return $this->textBody;
  }
  
  public function setTextSegmentsWithDescription($textSegmentsWithDescription)
  {
    $this->textSegmentsWithDescription = $textSegmentsWithDescription;
  }
  
  public function getTextSegmentsWithDescription()
  {
    return $this->textSegmentsWithDescription;
  }
}


class_alias(AppsDynamiteSharedTextWithDescription::class, 'Google_Service_CloudSearch_AppsDynamiteSharedTextWithDescription');
