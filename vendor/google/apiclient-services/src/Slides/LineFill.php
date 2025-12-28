<?php


namespace Google\Service\Slides;

class LineFill extends \Google\Model
{
  protected $solidFillType = SolidFill::class;
  protected $solidFillDataType = '';

  
  public function setSolidFill(SolidFill $solidFill)
  {
    $this->solidFill = $solidFill;
  }
  
  public function getSolidFill()
  {
    return $this->solidFill;
  }
}


class_alias(LineFill::class, 'Google_Service_Slides_LineFill');
