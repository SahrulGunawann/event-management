<?php


namespace Google\Service\Compute;

class OperationsScopedList extends \Google\Collection
{
  protected $collection_key = 'operations';
  protected $operationsType = Operation::class;
  protected $operationsDataType = 'array';
  protected $warningType = OperationsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
  
  public function setWarning(OperationsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(OperationsScopedList::class, 'Google_Service_Compute_OperationsScopedList');
