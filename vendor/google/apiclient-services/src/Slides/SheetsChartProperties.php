<?php


namespace Google\Service\Slides;

class SheetsChartProperties extends \Google\Model
{
  protected $chartImagePropertiesType = ImageProperties::class;
  protected $chartImagePropertiesDataType = '';

  
  public function setChartImageProperties(ImageProperties $chartImageProperties)
  {
    $this->chartImageProperties = $chartImageProperties;
  }
  
  public function getChartImageProperties()
  {
    return $this->chartImageProperties;
  }
}


class_alias(SheetsChartProperties::class, 'Google_Service_Slides_SheetsChartProperties');
