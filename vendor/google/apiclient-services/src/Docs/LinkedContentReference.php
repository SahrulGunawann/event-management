<?php


namespace Google\Service\Docs;

class LinkedContentReference extends \Google\Model
{
  protected $sheetsChartReferenceType = SheetsChartReference::class;
  protected $sheetsChartReferenceDataType = '';

  
  public function setSheetsChartReference(SheetsChartReference $sheetsChartReference)
  {
    $this->sheetsChartReference = $sheetsChartReference;
  }
  
  public function getSheetsChartReference()
  {
    return $this->sheetsChartReference;
  }
}


class_alias(LinkedContentReference::class, 'Google_Service_Docs_LinkedContentReference');
