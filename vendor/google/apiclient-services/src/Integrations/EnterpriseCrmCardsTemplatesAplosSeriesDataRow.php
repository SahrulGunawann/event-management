<?php


namespace Google\Service\Integrations;

class EnterpriseCrmCardsTemplatesAplosSeriesDataRow extends \Google\Model
{
  protected $xType = EnterpriseCrmCardsCellValue::class;
  protected $xDataType = '';
  public $x;
  protected $yType = EnterpriseCrmCardsCellValue::class;
  protected $yDataType = '';
  public $y;

  
  public function setX(EnterpriseCrmCardsCellValue $x)
  {
    $this->x = $x;
  }
  
  public function getX()
  {
    return $this->x;
  }
  
  public function setY(EnterpriseCrmCardsCellValue $y)
  {
    $this->y = $y;
  }
  
  public function getY()
  {
    return $this->y;
  }
}


class_alias(EnterpriseCrmCardsTemplatesAplosSeriesDataRow::class, 'Google_Service_Integrations_EnterpriseCrmCardsTemplatesAplosSeriesDataRow');
