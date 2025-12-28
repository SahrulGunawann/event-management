<?php


namespace Google\Service\Directory;

class CreatePrinterRequest extends \Google\Model
{
  
  public $parent;
  protected $printerType = Printer::class;
  protected $printerDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPrinter(Printer $printer)
  {
    $this->printer = $printer;
  }
  
  public function getPrinter()
  {
    return $this->printer;
  }
}


class_alias(CreatePrinterRequest::class, 'Google_Service_Directory_CreatePrinterRequest');
