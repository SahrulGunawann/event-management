<?php


namespace Google\Service\Compute;

class RoutersScopedList extends \Google\Collection
{
  protected $collection_key = 'routers';
  protected $routersType = Router::class;
  protected $routersDataType = 'array';
  protected $warningType = RoutersScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setRouters($routers)
  {
    $this->routers = $routers;
  }
  
  public function getRouters()
  {
    return $this->routers;
  }
  
  public function setWarning(RoutersScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(RoutersScopedList::class, 'Google_Service_Compute_RoutersScopedList');
