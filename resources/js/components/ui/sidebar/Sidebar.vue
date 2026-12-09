
<script setup lang="ts">
import type { SidebarProps } from "."
import { cn } from "@/lib/utils"
import { Sheet, SheetContent } from "@/components/ui/sheet"
import SheetDescription from "@/components/ui/sheet/SheetDescription.vue"
import SheetHeader from "@/components/ui/sheet/SheetHeader.vue"
import SheetTitle from "@/components/ui/sheet/SheetTitle.vue"
import { SIDEBAR_WIDTH_MOBILE, useSidebar } from "./utils"

defineOptions({
  inheritAttrs: false,
})

const props = withDefaults(defineProps<SidebarProps>(), {
  side: "left",
  variant: "sidebar",
  collapsible: "offcanvas",
})

const { isMobile, state, openMobile, setOpenMobile } = useSidebar()
</script>

<template>
  <!-- Non collapsible -->
  <div
    v-if="collapsible === 'none'"
    data-slot="sidebar"
    :class="cn(
      'flex h-full w-(--sidebar-width) flex-col',
      'bg-white text-slate-700',
      'border-r border-slate-200/80',
      'dark:bg-slate-950 dark:text-slate-200 dark:border-slate-800',
      props.class
    )"
    v-bind="$attrs"
  >
    <slot />
  </div>

  <!-- Mobile Sidebar -->
  <Sheet
    v-else-if="isMobile"
    :open="openMobile"
    v-bind="$attrs"
    @update:open="setOpenMobile"
  >
    <SheetContent
      data-sidebar="sidebar"
      data-slot="sidebar"
      data-mobile="true"
      :side="side"
      class="w-(--sidebar-width) border-slate-200 bg-white p-0 text-slate-700 shadow-2xl dark:border-slate-800 dark:bg-slate-950 dark:text-slate-200 [&>button]:hidden"
      :style="{
        '--sidebar-width': SIDEBAR_WIDTH_MOBILE,
      }"
    >
      <SheetHeader class="sr-only">
        <SheetTitle>Navigation Menu</SheetTitle>
        <SheetDescription>
          Main application navigation sidebar.
        </SheetDescription>
      </SheetHeader>

      <div class="flex h-full w-full flex-col">
        <slot />
      </div>
    </SheetContent>
  </Sheet>

  <!-- Desktop Sidebar -->
  <div
    v-else
    class="group peer hidden text-slate-700 dark:text-slate-200 md:block"
    data-slot="sidebar"
    :data-state="state"
    :data-collapsible="state === 'collapsed' ? collapsible : ''"
    :data-variant="variant"
    :data-side="side"
  >
    <!-- Sidebar Gap -->
    <div
      :class="cn(
        'relative w-(--sidebar-width) bg-transparent',
        'transition-[width] duration-300 ease-in-out',
        'group-data-[collapsible=offcanvas]:w-0',
        'group-data-[side=right]:rotate-180',
        variant === 'floating' || variant === 'inset'
          ? 'group-data-[collapsible=icon]:w-[calc(var(--sidebar-width-icon)+(--spacing(4)))]'
          : 'group-data-[collapsible=icon]:w-(--sidebar-width-icon)',
      )"
    />

    <!-- Sidebar Container -->
    <div
      :class="cn(
        'fixed inset-y-0 z-10 hidden h-svh',
        'w-(--sidebar-width)',
        'transition-[left,right,width] duration-300 ease-in-out',
        'md:flex',

        side === 'left'
          ? 'left-0 group-data-[collapsible=offcanvas]:left-[calc(var(--sidebar-width)*-1)]'
          : 'right-0 group-data-[collapsible=offcanvas]:right-[calc(var(--sidebar-width)*-1)]',

        variant === 'floating' || variant === 'inset'
          ? 'p-3 group-data-[collapsible=icon]:w-[calc(var(--sidebar-width-icon)+(--spacing(4))+2px)]'
          : 'group-data-[collapsible=icon]:w-(--sidebar-width-icon)',

        props.class,
      )"
      v-bind="$attrs"
    >
      <!-- Inner Sidebar -->
      <div
        data-sidebar="sidebar"
        :class="cn(
          'flex h-full w-full flex-col overflow-hidden',
          'bg-white text-slate-700',
          'dark:bg-slate-950 dark:text-slate-200',

          variant === 'floating'
            ? 'rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/40 dark:border-slate-800 dark:shadow-black/20'
            : variant === 'inset'
              ? 'rounded-xl border border-slate-200/80 dark:border-slate-800'
              : 'border-r border-slate-200/80 dark:border-slate-800'
        )"
      >
        <slot />
      </div>
    </div>
  </div>
</template>
