<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Location extends \Google\Collection
{
  protected $collection_key = 'contentLocations';
  protected $byteRangeType = GooglePrivacyDlpV2Range::class;
  protected $byteRangeDataType = '';
  protected $codepointRangeType = GooglePrivacyDlpV2Range::class;
  protected $codepointRangeDataType = '';
  protected $containerType = GooglePrivacyDlpV2Container::class;
  protected $containerDataType = '';
  protected $contentLocationsType = GooglePrivacyDlpV2ContentLocation::class;
  protected $contentLocationsDataType = 'array';

  
  public function setByteRange(GooglePrivacyDlpV2Range $byteRange)
  {
    $this->byteRange = $byteRange;
  }
  
  public function getByteRange()
  {
    return $this->byteRange;
  }
  
  public function setCodepointRange(GooglePrivacyDlpV2Range $codepointRange)
  {
    $this->codepointRange = $codepointRange;
  }
  
  public function getCodepointRange()
  {
    return $this->codepointRange;
  }
  
  public function setContainer(GooglePrivacyDlpV2Container $container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setContentLocations($contentLocations)
  {
    $this->contentLocations = $contentLocations;
  }
  
  public function getContentLocations()
  {
    return $this->contentLocations;
  }
}


class_alias(GooglePrivacyDlpV2Location::class, 'Google_Service_DLP_GooglePrivacyDlpV2Location');
