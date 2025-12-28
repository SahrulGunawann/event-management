<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1StyleGuide extends \Google\Model
{
  
  public const LINTER_LINTER_UNSPECIFIED = 'LINTER_UNSPECIFIED';
  
  public const LINTER_SPECTRAL = 'SPECTRAL';
  
  public const LINTER_OTHER = 'OTHER';
  protected $contentsType = GoogleCloudApihubV1StyleGuideContents::class;
  protected $contentsDataType = '';
  
  public $linter;
  
  public $name;

  
  public function setContents(GoogleCloudApihubV1StyleGuideContents $contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setLinter($linter)
  {
    $this->linter = $linter;
  }
  
  public function getLinter()
  {
    return $this->linter;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudApihubV1StyleGuide::class, 'Google_Service_APIhub_GoogleCloudApihubV1StyleGuide');
