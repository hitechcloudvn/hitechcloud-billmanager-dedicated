<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Dedicated Server for BILLmanager"></p>

# HiTechCloud Dedicated Server for BILLmanager: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

BILLmanager 6 processing module that orders HiTechCloud Dedicated Server for your tariffs.

Download: [PowerPoint](hitechcloud-billmanager-dedicated-en.pptx) · [PDF](hitechcloud-billmanager-dedicated-en.pdf)

## Physical servers, sold like any other plan

| Before | With this project |
| --- | --- |
| Physical server orders are retyped by hand into the supplier portal | open places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry only settles the open invoice, it never orders twice |
| Failed operations are found only when a customer complains | Errors are stored on the operation; after 10 attempts a task is opened |

## What the processing module does

<img src="images/features-en.png" alt="Order and payment; Tariff mapping; Renewal once per period; Status sync; Suspend by power; Errors become tasks">

## From paid invoice to a physical server

<img src="images/flow-en.png" alt="Order paid → Tariff resolved → Ordered and paid → Server handed over">

## What install.sh copies

| Part | What it does |
| --- | --- |
| processing/pmhitechclouddedicated | Executable that BILLmanager starts for each command |
| etc/xml/ | billmgr_mod_pmhitechclouddedicated.xml: module description, settings form, tariff form |
| lib/ + vendor/ | hitechcloud-billmanager-core and the HiTechCloud PHP SDK |
| install.sh, uninstall.sh | Copy into /usr/local/mgr5 and clear the XML cache, or remove |
| Product type | hitechclouddedicated (recommended), or the standard type dedic, colocation |

## Install on BILLmanager 6

1. Check SHA256SUMS, unzip and run install.sh as root
2. Add the product type hitechclouddedicated
3. Add the processing module, choose OTE and check the connection
4. Create tariffs and link each one to a HiTechCloud product

```bash
unzip hitechcloud-billmanager-dedicated-vX.Y.Z.zip
sh hitechcloud-billmanager-dedicated/install.sh

# list products, cycles and marked-up prices
export HITECHCLOUD_TOKEN=hbuat_...
cd /usr/local/mgr5/lib/hitechcloud-billmanager-dedicated
vendor/bin/hitechcloud-billmanager-catalog \
  dedicated --markup=1.2 --rounding=1000
```

## Check these before you sell

- **Not run on a real BILLmanager yet.** Checked with a BILLmanager simulation and the OTE sandbox. Test on your own installation with OTE first
- **Requirements.** BILLmanager 6, php-cli 8.1+ with pdo_mysql, simplexml, dom and proc_open, HiTechCloud token and credit
- **Not implemented.** Tariff import, statistics, password change and control panel login; add-on changes are not forwarded
- **Power off is not cancellation.** A suspended server is powered off but stays billed to your HiTechCloud account until you cancel it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-billmanager-dedicated-en.pdf)
