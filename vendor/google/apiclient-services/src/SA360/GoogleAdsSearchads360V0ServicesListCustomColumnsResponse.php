<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesListCustomColumnsResponse extends \Google\Collection
{
  protected $collection_key = 'customColumns';
  protected $customColumnsType = GoogleAdsSearchads360V0ResourcesCustomColumn::class;
  protected $customColumnsDataType = 'array';

  
  public function setCustomColumns($customColumns)
  {
    $this->customColumns = $customColumns;
  }
  
  public function getCustomColumns()
  {
    return $this->customColumns;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesListCustomColumnsResponse::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesListCustomColumnsResponse');
