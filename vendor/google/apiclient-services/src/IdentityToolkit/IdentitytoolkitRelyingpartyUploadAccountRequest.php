<?php


namespace Google\Service\IdentityToolkit;

class IdentitytoolkitRelyingpartyUploadAccountRequest extends \Google\Collection
{
  protected $collection_key = 'users';
  
  public $allowOverwrite;
  
  public $blockSize;
  
  public $cpuMemCost;
  
  public $delegatedProjectNumber;
  
  public $dkLen;
  
  public $hashAlgorithm;
  
  public $memoryCost;
  
  public $parallelization;
  
  public $rounds;
  
  public $saltSeparator;
  
  public $sanityCheck;
  
  public $signerKey;
  
  public $targetProjectId;
  protected $usersType = UserInfo::class;
  protected $usersDataType = 'array';

  
  public function setAllowOverwrite($allowOverwrite)
  {
    $this->allowOverwrite = $allowOverwrite;
  }
  
  public function getAllowOverwrite()
  {
    return $this->allowOverwrite;
  }
  
  public function setBlockSize($blockSize)
  {
    $this->blockSize = $blockSize;
  }
  
  public function getBlockSize()
  {
    return $this->blockSize;
  }
  
  public function setCpuMemCost($cpuMemCost)
  {
    $this->cpuMemCost = $cpuMemCost;
  }
  
  public function getCpuMemCost()
  {
    return $this->cpuMemCost;
  }
  
  public function setDelegatedProjectNumber($delegatedProjectNumber)
  {
    $this->delegatedProjectNumber = $delegatedProjectNumber;
  }
  
  public function getDelegatedProjectNumber()
  {
    return $this->delegatedProjectNumber;
  }
  
  public function setDkLen($dkLen)
  {
    $this->dkLen = $dkLen;
  }
  
  public function getDkLen()
  {
    return $this->dkLen;
  }
  
  public function setHashAlgorithm($hashAlgorithm)
  {
    $this->hashAlgorithm = $hashAlgorithm;
  }
  
  public function getHashAlgorithm()
  {
    return $this->hashAlgorithm;
  }
  
  public function setMemoryCost($memoryCost)
  {
    $this->memoryCost = $memoryCost;
  }
  
  public function getMemoryCost()
  {
    return $this->memoryCost;
  }
  
  public function setParallelization($parallelization)
  {
    $this->parallelization = $parallelization;
  }
  
  public function getParallelization()
  {
    return $this->parallelization;
  }
  
  public function setRounds($rounds)
  {
    $this->rounds = $rounds;
  }
  
  public function getRounds()
  {
    return $this->rounds;
  }
  
  public function setSaltSeparator($saltSeparator)
  {
    $this->saltSeparator = $saltSeparator;
  }
  
  public function getSaltSeparator()
  {
    return $this->saltSeparator;
  }
  
  public function setSanityCheck($sanityCheck)
  {
    $this->sanityCheck = $sanityCheck;
  }
  
  public function getSanityCheck()
  {
    return $this->sanityCheck;
  }
  
  public function setSignerKey($signerKey)
  {
    $this->signerKey = $signerKey;
  }
  
  public function getSignerKey()
  {
    return $this->signerKey;
  }
  
  public function setTargetProjectId($targetProjectId)
  {
    $this->targetProjectId = $targetProjectId;
  }
  
  public function getTargetProjectId()
  {
    return $this->targetProjectId;
  }
  
  public function setUsers($users)
  {
    $this->users = $users;
  }
  
  public function getUsers()
  {
    return $this->users;
  }
}


class_alias(IdentitytoolkitRelyingpartyUploadAccountRequest::class, 'Google_Service_IdentityToolkit_IdentitytoolkitRelyingpartyUploadAccountRequest');
