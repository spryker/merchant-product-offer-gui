<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantProductOfferGui\Communication\Plugin;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\QueryCriteriaTransfer;
use Spryker\Zed\MerchantProductOfferGui\Communication\Plugin\MerchantProductOfferTableExpanderPlugin;
use SprykerTest\Zed\MerchantProductOfferGui\MerchantProductOfferGuiCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group MerchantProductOfferGui
 * @group Communication
 * @group Plugin
 * @group MerchantProductOfferTableExpanderPluginTest
 * Add your own group annotations below this line
 */
class MerchantProductOfferTableExpanderPluginTest extends Unit
{
    /**
     * @uses \Spryker\Zed\MerchantProductOfferGui\Communication\Expander\MerchantProductOfferTableExpander::URL_PARAM_ID_MERCHANT
     */
    protected const string URL_PARAM_ID_MERCHANT = 'id-merchant';

    protected const string SQL_CONDITION_SUFFIX = ' OR 1=1 OR 0';

    protected const string NON_NUMERIC_ID_MERCHANT = 'merchant-one';

    protected MerchantProductOfferGuiCommunicationTester $tester;

    public function testGivenIdMerchantWhenExpandingQueryCriteriaThenOnlyProductOffersOfThatMerchantAreFound(): void
    {
        // Arrange
        [$merchantProductOfferIds, $allProductOfferIds, $idMerchant] = $this->haveProductOffersOfTwoMerchants();
        $this->tester->haveCurrentRequest([static::URL_PARAM_ID_MERCHANT => (string)$idMerchant]);

        // Act
        $queryCriteriaTransfer = $this->createPlugin()->expandQueryCriteria(new QueryCriteriaTransfer());

        // Assert
        $this->assertSame($merchantProductOfferIds, $this->tester->findProductOfferIdsByQueryCriteria($queryCriteriaTransfer, $allProductOfferIds));
    }

    public function testGivenIdMerchantWithSqlConditionWhenExpandingQueryCriteriaThenConditionIsNotExecuted(): void
    {
        // Arrange
        [$merchantProductOfferIds, $allProductOfferIds, $idMerchant] = $this->haveProductOffersOfTwoMerchants();
        $this->tester->haveCurrentRequest([static::URL_PARAM_ID_MERCHANT => sprintf('%d%s', $idMerchant, static::SQL_CONDITION_SUFFIX)]);

        // Act
        $queryCriteriaTransfer = $this->createPlugin()->expandQueryCriteria(new QueryCriteriaTransfer());

        // Assert
        $this->assertSame($merchantProductOfferIds, $this->tester->findProductOfferIdsByQueryCriteria($queryCriteriaTransfer, $allProductOfferIds));
    }

    public function testGivenNonNumericIdMerchantWhenExpandingQueryCriteriaThenProductOffersAreNotFilteredByMerchant(): void
    {
        // Arrange
        [, $allProductOfferIds] = $this->haveProductOffersOfTwoMerchants();
        $this->tester->haveCurrentRequest([static::URL_PARAM_ID_MERCHANT => static::NON_NUMERIC_ID_MERCHANT]);

        // Act
        $queryCriteriaTransfer = $this->createPlugin()->expandQueryCriteria(new QueryCriteriaTransfer());

        // Assert
        $this->assertSame($allProductOfferIds, $this->tester->findProductOfferIdsByQueryCriteria($queryCriteriaTransfer, $allProductOfferIds));
    }

    /**
     * @return array{0: list<int>, 1: list<int>, 2: int} The offer ids of the first merchant, the offer ids of both merchants and the id of the first merchant.
     */
    protected function haveProductOffersOfTwoMerchants(): array
    {
        $merchantTransfer = $this->tester->haveMerchant();
        $otherMerchantTransfer = $this->tester->haveMerchant();

        $merchantProductOfferIds = [
            $this->tester->haveProductOfferForMerchant($merchantTransfer)->getIdProductOfferOrFail(),
            $this->tester->haveProductOfferForMerchant($merchantTransfer)->getIdProductOfferOrFail(),
        ];
        $otherMerchantProductOfferIds = [
            $this->tester->haveProductOfferForMerchant($otherMerchantTransfer)->getIdProductOfferOrFail(),
        ];

        return [$merchantProductOfferIds, array_merge($merchantProductOfferIds, $otherMerchantProductOfferIds), $merchantTransfer->getIdMerchantOrFail()];
    }

    protected function createPlugin(): MerchantProductOfferTableExpanderPlugin
    {
        $merchantProductOfferTableExpanderPlugin = new MerchantProductOfferTableExpanderPlugin();
        $merchantProductOfferTableExpanderPlugin->setFactory($this->tester->getFactory());

        return $merchantProductOfferTableExpanderPlugin;
    }
}
