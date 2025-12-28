<?php


namespace Google\Service\Sheets;

class UpdateChartSpecRequest extends \Google\Model
{
  
  public $chartId;
  protected $specType = ChartSpec::class;
  protected $specDataType = '';

  
  public function setChartId($chartId)
  {
    $this->chartId = $chartId;
  }
  
  public function getChartId()
  {
    return $this->chartId;
  }
  
  public function setSpec(ChartSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(UpdateChartSpecRequest::class, 'Google_Service_Sheets_UpdateChartSpecRequest');
