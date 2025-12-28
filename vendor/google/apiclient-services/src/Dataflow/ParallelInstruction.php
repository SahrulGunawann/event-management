<?php


namespace Google\Service\Dataflow;

class ParallelInstruction extends \Google\Collection
{
  protected $collection_key = 'outputs';
  protected $flattenType = FlattenInstruction::class;
  protected $flattenDataType = '';
  
  public $name;
  
  public $originalName;
  protected $outputsType = InstructionOutput::class;
  protected $outputsDataType = 'array';
  protected $parDoType = ParDoInstruction::class;
  protected $parDoDataType = '';
  protected $partialGroupByKeyType = PartialGroupByKeyInstruction::class;
  protected $partialGroupByKeyDataType = '';
  protected $readType = ReadInstruction::class;
  protected $readDataType = '';
  
  public $systemName;
  protected $writeType = WriteInstruction::class;
  protected $writeDataType = '';

  
  public function setFlatten(FlattenInstruction $flatten)
  {
    $this->flatten = $flatten;
  }
  
  public function getFlatten()
  {
    return $this->flatten;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginalName($originalName)
  {
    $this->originalName = $originalName;
  }
  
  public function getOriginalName()
  {
    return $this->originalName;
  }
  
  public function setOutputs($outputs)
  {
    $this->outputs = $outputs;
  }
  
  public function getOutputs()
  {
    return $this->outputs;
  }
  
  public function setParDo(ParDoInstruction $parDo)
  {
    $this->parDo = $parDo;
  }
  
  public function getParDo()
  {
    return $this->parDo;
  }
  
  public function setPartialGroupByKey(PartialGroupByKeyInstruction $partialGroupByKey)
  {
    $this->partialGroupByKey = $partialGroupByKey;
  }
  
  public function getPartialGroupByKey()
  {
    return $this->partialGroupByKey;
  }
  
  public function setRead(ReadInstruction $read)
  {
    $this->read = $read;
  }
  
  public function getRead()
  {
    return $this->read;
  }
  
  public function setSystemName($systemName)
  {
    $this->systemName = $systemName;
  }
  
  public function getSystemName()
  {
    return $this->systemName;
  }
  
  public function setWrite(WriteInstruction $write)
  {
    $this->write = $write;
  }
  
  public function getWrite()
  {
    return $this->write;
  }
}


class_alias(ParallelInstruction::class, 'Google_Service_Dataflow_ParallelInstruction');
