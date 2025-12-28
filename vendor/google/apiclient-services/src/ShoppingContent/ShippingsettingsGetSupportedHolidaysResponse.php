<?php


namespace Google\Service\ShoppingContent;

class ShippingsettingsGetSupportedHolidaysResponse extends \Google\Collection
{
  protected $collection_key = 'holidays';
  protected $holidaysType = HolidaysHoliday::class;
  protected $holidaysDataType = 'array';
  
  public $kind;

  
  public function setHolidays($holidays)
  {
    $this->holidays = $holidays;
  }
  
  public function getHolidays()
  {
    return $this->holidays;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ShippingsettingsGetSupportedHolidaysResponse::class, 'Google_Service_ShoppingContent_ShippingsettingsGetSupportedHolidaysResponse');
