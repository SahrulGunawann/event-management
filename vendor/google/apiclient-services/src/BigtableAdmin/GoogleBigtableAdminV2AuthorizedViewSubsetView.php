<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2AuthorizedViewSubsetView extends \Google\Collection
{
  protected $collection_key = 'rowPrefixes';
  protected $familySubsetsType = GoogleBigtableAdminV2AuthorizedViewFamilySubsets::class;
  protected $familySubsetsDataType = 'map';
  
  public $rowPrefixes;

  
  public function setFamilySubsets($familySubsets)
  {
    $this->familySubsets = $familySubsets;
  }
  
  public function getFamilySubsets()
  {
    return $this->familySubsets;
  }
  
  public function setRowPrefixes($rowPrefixes)
  {
    $this->rowPrefixes = $rowPrefixes;
  }
  
  public function getRowPrefixes()
  {
    return $this->rowPrefixes;
  }
}


class_alias(GoogleBigtableAdminV2AuthorizedViewSubsetView::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2AuthorizedViewSubsetView');
