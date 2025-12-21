<?php


namespace Google\Service\Sheets;

class ChartCustomNumberFormatOptions extends \Google\Model
{
  
  public $prefix;
  
  public $suffix;

  
  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }
  
  public function getPrefix()
  {
    return $this->prefix;
  }
  
  public function setSuffix($suffix)
  {
    $this->suffix = $suffix;
  }
  
  public function getSuffix()
  {
    return $this->suffix;
  }
}


class_alias(ChartCustomNumberFormatOptions::class, 'Google_Service_Sheets_ChartCustomNumberFormatOptions');
