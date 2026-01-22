import { ref } from 'vue';

const TOAST_LIMIT = 1;
const TOAST_REMOVE_DELAY = 1000000;

const toasts = ref([]);
let count = 0;

function genId() {
    count = (count + 1) % Number.MAX_VALUE;
    return count.toString();
}

export function useToast() {
    const toast = ({ ...props }) => {
        const id = genId();

        const update = (props) => {
            toasts.value = toasts.value.map((t) =>
                t.id === id ? { ...t, ...props } : t
            );
        };

        const dismiss = () => {
            toasts.value = toasts.value.filter((t) => t.id !== id);
        };

        toasts.value = [
            ...toasts.value,
            {
                ...props,
                id,
                open: true,
                onOpenChange: (open) => {
                    if (!open) dismiss();
                },
            },
        ];

        return {
            id,
            dismiss,
            update,
        };
    };

    return {
        toast,
        toasts,
        dismiss: (toastId) => {
            toasts.value = toasts.value.filter((t) => t.id !== toastId);
        },
    };
}
