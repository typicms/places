<x-core::layouts.admin :title="__('Places')">
    <item-list
        url-base="/api/places"
        fields="id,image_id,address,status,title"
        table="places"
        title="places"
        include="image"
        :exportable="true"
        :searchable="['title']"
        :sorting="['-id']"
    >
        <template #top-buttons v-if="$can('create places')">
            <x-core::create-button :url="route('admin::create-place')" :label="__('Create place')" />
        </template>

        <template #columns="{ sortArray }">
            <item-list-column-header
                name="checkbox"
                v-if="$can('update places')||$can('delete places')"
            ></item-list-column-header>
            <item-list-column-header
                name="status_translated"
                sortable
                :sort-array="sortArray"
                :label="$t('Status')"
            ></item-list-column-header>
            <item-list-column-header name="image" :label="$t('Image')"></item-list-column-header>
            <item-list-column-header
                name="title_translated"
                sortable
                :sort-array="sortArray"
                :label="$t('Title')"
            ></item-list-column-header>
        </template>

        <template #table-row="{ model, checkedModels, loading }">
            <td class="checkbox" v-if="$can('update places')||$can('delete places')">
                <item-list-checkbox
                    :model="model"
                    :checked-models-prop="checkedModels"
                    :loading="loading"
                ></item-list-checkbox>
            </td>
            <td>
                <item-list-status-button :model="model"></item-list-status-button>
            </td>
            <td><img v-if="model.image_id" :src="model.thumb" alt="" height="27" /></td>
            <td>
                <item-list-edit-link
                    :url="'/admin/places/' + model.id + '/edit'"
                    :enabled="$can('update places')"
                    :label="model.title_translated"
                ></item-list-edit-link>
            </td>
        </template>
    </item-list>
</x-core::layouts.admin>
