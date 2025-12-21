<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5HashListMetadata extends \Google\Collection
{
  
  public const HASH_LENGTH_HASH_LENGTH_UNSPECIFIED = 'HASH_LENGTH_UNSPECIFIED';
  
  public const HASH_LENGTH_FOUR_BYTES = 'FOUR_BYTES';
  
  public const HASH_LENGTH_EIGHT_BYTES = 'EIGHT_BYTES';
  
  public const HASH_LENGTH_SIXTEEN_BYTES = 'SIXTEEN_BYTES';
  
  public const HASH_LENGTH_THIRTY_TWO_BYTES = 'THIRTY_TWO_BYTES';
  protected $collection_key = 'threatTypes';
  
  public $description;
  
  public $hashLength;
  
  public $likelySafeTypes;
  
  public $threatTypes;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHashLength($hashLength)
  {
    $this->hashLength = $hashLength;
  }
  
  public function getHashLength()
  {
    return $this->hashLength;
  }
  
  public function setLikelySafeTypes($likelySafeTypes)
  {
    $this->likelySafeTypes = $likelySafeTypes;
  }
  
  public function getLikelySafeTypes()
  {
    return $this->likelySafeTypes;
  }
  
  public function setThreatTypes($threatTypes)
  {
    $this->threatTypes = $threatTypes;
  }
  
  public function getThreatTypes()
  {
    return $this->threatTypes;
  }
}


class_alias(GoogleSecuritySafebrowsingV5HashListMetadata::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5HashListMetadata');
