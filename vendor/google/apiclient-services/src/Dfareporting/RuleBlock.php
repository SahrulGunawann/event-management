<?php


namespace Google\Service\Dfareporting;

class RuleBlock extends \Google\Collection
{
  protected $collection_key = 'fieldFilter';
  protected $fieldFilterType = FieldFilter::class;
  protected $fieldFilterDataType = 'array';

  
  public function setFieldFilter($fieldFilter)
  {
    $this->fieldFilter = $fieldFilter;
  }
  
  public function getFieldFilter()
  {
    return $this->fieldFilter;
  }
}


class_alias(RuleBlock::class, 'Google_Service_Dfareporting_RuleBlock');
