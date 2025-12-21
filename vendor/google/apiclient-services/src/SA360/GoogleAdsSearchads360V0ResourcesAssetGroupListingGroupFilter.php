<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAssetGroupListingGroupFilter extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_SUBDIVISION = 'SUBDIVISION';
  
  public const TYPE_UNIT_INCLUDED = 'UNIT_INCLUDED';
  
  public const TYPE_UNIT_EXCLUDED = 'UNIT_EXCLUDED';
  
  public const VERTICAL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const VERTICAL_UNKNOWN = 'UNKNOWN';
  
  public const VERTICAL_SHOPPING = 'SHOPPING';
  
  public $assetGroup;
  protected $caseValueType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimension::class;
  protected $caseValueDataType = '';
  
  public $id;
  
  public $parentListingGroupFilter;
  protected $pathType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionPath::class;
  protected $pathDataType = '';
  
  public $resourceName;
  
  public $type;
  
  public $vertical;

  
  public function setAssetGroup($assetGroup)
  {
    $this->assetGroup = $assetGroup;
  }
  
  public function getAssetGroup()
  {
    return $this->assetGroup;
  }
  
  public function setCaseValue(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimension $caseValue)
  {
    $this->caseValue = $caseValue;
  }
  
  public function getCaseValue()
  {
    return $this->caseValue;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setParentListingGroupFilter($parentListingGroupFilter)
  {
    $this->parentListingGroupFilter = $parentListingGroupFilter;
  }
  
  public function getParentListingGroupFilter()
  {
    return $this->parentListingGroupFilter;
  }
  
  public function setPath(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionPath $path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVertical($vertical)
  {
    $this->vertical = $vertical;
  }
  
  public function getVertical()
  {
    return $this->vertical;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAssetGroupListingGroupFilter::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAssetGroupListingGroupFilter');
