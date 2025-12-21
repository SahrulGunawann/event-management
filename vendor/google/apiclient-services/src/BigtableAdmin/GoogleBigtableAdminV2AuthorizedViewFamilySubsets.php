<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2AuthorizedViewFamilySubsets extends \Google\Collection
{
  protected $collection_key = 'qualifiers';
  
  public $qualifierPrefixes;
  
  public $qualifiers;

  
  public function setQualifierPrefixes($qualifierPrefixes)
  {
    $this->qualifierPrefixes = $qualifierPrefixes;
  }
  
  public function getQualifierPrefixes()
  {
    return $this->qualifierPrefixes;
  }
  
  public function setQualifiers($qualifiers)
  {
    $this->qualifiers = $qualifiers;
  }
  
  public function getQualifiers()
  {
    return $this->qualifiers;
  }
}


class_alias(GoogleBigtableAdminV2AuthorizedViewFamilySubsets::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2AuthorizedViewFamilySubsets');
